<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\inc\HTException;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Tests of the parts of the server-side keyspace calculation which need no
 * database: building the arguments of the '--keyspace' invocation from the
 * attack command, rejecting options and paths which must not run on the
 * server, and reading the keyspace from the output of the cracker.
 */
final class KeyspaceUtilsTest extends TestCase {
  private string $filesDir;

  #[Override]
  protected function setUp(): void {
    parent::setUp();
    $this->filesDir = sys_get_temp_dir() . '/hashtopolis-keyspace-files-' . uniqid();
    mkdir($this->filesDir);
    file_put_contents($this->filesDir . '/words.txt', "a\nb\n");
    file_put_contents($this->filesDir . '/best.rule', ":\n");
  }

  #[Override]
  protected function tearDown(): void {
    exec('rm -rf ' . escapeshellarg($this->filesDir));
    parent::tearDown();
  }

  /**
   * @throws HTException
   */
  public function testBuildArgumentsLikeTheAgent(): void {
    $args = KeyspaceUtils::buildArguments('-a 0 #HL# words.txt -r best.rule', '#HL#', 1000, false, $this->filesDir);
    $this->assertSame(
      ['--keyspace', '--quiet', '-a', '0', $this->filesDir . '/words.txt', '-r', $this->filesDir . '/best.rule', '--hash-type=1000'],
      $args
    );
  }

  /**
   * @throws HTException
   */
  public function testBuildArgumentsResolvesFileAsOptionValue(): void {
    $args = KeyspaceUtils::buildArguments('#HL# -a 0 words.txt --rules-file=best.rule', '#HL#', 0, false, $this->filesDir);
    $this->assertContains('--rules-file=' . $this->filesDir . '/best.rule', $args);
  }

  /**
   * Parts which are no file of the files directory, e.g. masks, are kept as
   * they are, and repeated whitespace does not create empty arguments.
   *
   * @throws HTException
   */
  public function testBuildArgumentsKeepsOtherParts(): void {
    $args = KeyspaceUtils::buildArguments('  -a 3   #HL#  ?l?l?d  -w3 rules/local.rule ', '#HL#', 0, false, $this->filesDir);
    $this->assertSame(['--keyspace', '--quiet', '-a', '3', '?l?l?d', '-w3', 'rules/local.rule', '--hash-type=0'], $args);
  }

  /**
   * @throws HTException
   */
  public function testBuildArgumentsAddsSlowCandidatesForBrain(): void {
    $args = KeyspaceUtils::buildArguments('-a 0 #HL# words.txt', '#HL#', 0, true, $this->filesDir);
    $this->assertSame('-S', end($args));
  }

  /**
   * Options which make hashcat write files, use sessions, load code or
   * start a server, as well as absolute paths and paths leaving the working
   * directory, must never run on the server.
   */
  public static function rejectedAttackCommands(): array {
    return [
      'short outfile' => ['-a 0 #HL# words.txt -o found.txt'],
      'short outfile with value' => ['-a 0 #HL# words.txt -ofound.txt'],
      'outfile in a group' => ['-a 0 #HL# words.txt -Oo found.txt'],
      'long outfile' => ['-a 0 #HL# words.txt --outfile=found.txt'],
      'prefix of outfile' => ['-a 0 #HL# words.txt --outf found.txt'],
      'uppercase outfile' => ['-a 0 #HL# words.txt --OUTFILE=found.txt'],
      'outfile check dir' => ['-a 0 #HL# words.txt --outfile-check-dir=x'],
      'potfile path' => ['-a 0 #HL# words.txt --potfile-path=x.pot'],
      'session' => ['-a 0 #HL# words.txt --session=x'],
      'restore' => ['-a 0 #HL# words.txt --restore'],
      'restore file path' => ['-a 0 #HL# words.txt --restore-file-path=x'],
      'induction dir' => ['-a 0 #HL# words.txt --induction-dir=x'],
      'debug file' => ['-a 0 #HL# words.txt --debug-file=x'],
      'brain server' => ['-a 0 #HL# words.txt --brain-server'],
      'bridge parameter' => ['-a 0 #HL# words.txt --bridge-parameter1=x.py'],
      'absolute path' => ['-a 0 #HL# /etc/passwd'],
      'absolute path as value' => ['-a 0 #HL# words.txt --rules-file=/etc/passwd'],
      'home path' => ['-a 0 #HL# ~/words.txt'],
      'parent directory' => ['-a 0 #HL# ../config/words.txt'],
      'parent directory as value' => ['-a 0 #HL# words.txt -r rules/../../x.rule'],
    ];
  }

  #[DataProvider('rejectedAttackCommands')]
  public function testBuildArgumentsRejects(string $attackCmd): void {
    $this->expectException(HTException::class);
    KeyspaceUtils::buildArguments($attackCmd, '#HL#', 0, false, $this->filesDir);
  }

  /**
   * Options which only resemble a rejected one stay allowed.
   */
  public static function allowedAttackCommands(): array {
    return [
      'outfile format' => ['-a 0 #HL# words.txt --outfile-format=1,2'],
      'restore disable' => ['-a 0 #HL# words.txt --restore-disable'],
      'potfile disable' => ['-a 0 #HL# words.txt --potfile-disable'],
      'optimized kernel' => ['-a 0 #HL# words.txt -O'],
      'option value containing o' => ['-a3 #HL# -1 ?l?o ?1?1'],
      'brain client' => ['-a 0 #HL# words.txt --brain-client'],
      'end of options' => ['-a 0 #HL# -- words.txt'],
    ];
  }

  /**
   * @throws HTException
   */
  #[DataProvider('allowedAttackCommands')]
  public function testBuildArgumentsAllows(string $attackCmd): void {
    $args = KeyspaceUtils::buildArguments($attackCmd, '#HL#', 0, false, $this->filesDir);
    $this->assertSame('--keyspace', $args[0]);
  }

  /**
   * @throws HTException
   */
  public function testParseKeyspaceTakesLastNumber(): void {
    $this->assertSame(14344384, KeyspaceUtils::parseKeyspace("14344384\n"));
    $this->assertSame(81450625, KeyspaceUtils::parseKeyspace("nvmlDeviceGetFanSpeed(): Not Supported\r\n\r\n81450625\r\n"));
    $this->assertSame(PHP_INT_MAX, KeyspaceUtils::parseKeyspace((string)PHP_INT_MAX));
  }

  public static function invalidKeyspaceOutputs(): array {
    return [
      'empty' => [''],
      'no number' => ["hashcat: some error\n"],
      'zero' => ["0\n"],
      'negative' => ["-5\n"],
      'too large' => ["9223372036854775808\n"],
      'far too large' => ["123456789012345678901234567890\n"],
    ];
  }

  #[DataProvider('invalidKeyspaceOutputs')]
  public function testParseKeyspaceRejects(string $output): void {
    $this->expectException(HTException::class);
    KeyspaceUtils::parseKeyspace($output);
  }
}
