<?php

namespace Hashtopolis\inc\jobs;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\BackgroundJob;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\HashType;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\inc\defines\DBackgroundJobStatus;
use Hashtopolis\inc\defines\DBackgroundJobType;
use Hashtopolis\inc\utils\BackgroundJobUtils;
use Hashtopolis\inc\utils\CrackerScanUtils;
use Hashtopolis\inc\utils\CrackerUtils;
use Hashtopolis\TestBase;
use Override;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * End-to-end tests of the scan_cracker background job. The cracker binary
 * archives are fakes: a shell script named '<binaryName>.bin' which echoes
 * its version for '--version' and a canned '--example-hashes' report, with
 * '--machine-readable' for the JSON report of hashcat 6.2.6 and newer and
 * without it for the plain report of older versions, packed into a 7z
 * archive. No hashcat binary is needed to run them.
 */
final class ScanCrackerJobTest extends TestBase {
  private const SEVEN_ZIP_MAGIC = "\x37\x7A\xBC\xAF\x27\x1C";

  /** @var int[] ids of the hashtypes the scan of the tests creates */
  private array $scanHashtypeIds = [99901, 99902, 99903];

  /** @var int[] ids of the binaries the tests created, for archive cleanup */
  private array $testBinaryIds = [];

  private string|false $savedBackendUrl = false;

  /** canned '--example-hashes --machine-readable' report of the fake cracker binary */
  private const MODES_OUTPUT_V1 = 'hashcat (v9.9.9) starting in autodetect mode' . "\n" .
    "\n" .
    '{"0": { "name": "MD5", "slow_hash": false, "is_salted": false, "salt_type": null },' .
    ' "99901": { "name": "Fake Mode One", "slow_hash": false, "is_salted": false, "salt_type": null },' .
    ' "99902": { "name": "Fake Salted Mode", "slow_hash": true, "is_salted": true, "salt_type": "generic" }}' . "\n";

  /** second version of the fake binary: one mode dropped, one new added */
  private const MODES_OUTPUT_V2 = 'hashcat (v9.9.9) starting in autodetect mode' . "\n" .
    "\n" .
    '{"0": { "name": "MD5", "slow_hash": false, "is_salted": false, "salt_type": null },' .
    ' "99902": { "name": "Fake Salted Mode", "slow_hash": true, "is_salted": true, "salt_type": "generic" },' .
    ' "99903": { "name": "Fake Mode Three", "slow_hash": false, "is_salted": true, "salt_type": "embedded" }}' . "\n";

  /**
   * Canned plain '--example-hashes' report of a fake hashcat before 6.2.6:
   * the block format hashcat 6.2.0 to 6.2.5 prints, with the salt and
   * slow-hash details of the fake modes.
   */
  private const PLAIN_MODES_OUTPUT = 'hashcat (v6.2.5) starting in autodetect mode' . "\n" .
    "\n" .
    "Hash Info:\n" .
    "==========\n" .
    "\n" .
    "Hash mode #0\n" .
    "  Name................: MD5\n" .
    "  Category............: Raw Hash\n" .
    "  Slow.Hash...........: No\n" .
    "  Kernel.Type(s)......: pure, optimized\n" .
    "  Example.Hash.Format.: plain\n" .
    "  Example.Hash........: 8743b52063cd84097a65d1633f5c74f5\n" .
    "  Example.Pass........: hashcat\n" .
    "  Benchmark.Mask......: ?b?b?b?b?b?b?b\n" .
    "\n" .
    "Hash mode #99901\n" .
    "  Name................: Fake Mode One\n" .
    "  Slow.Hash...........: No\n" .
    "  Example.Hash.Format.: plain\n" .
    "  Example.Hash........: 8743b52063cd84097a65d1633f5c74f5\n" .
    "  Example.Pass........: hashcat\n" .
    "\n" .
    "Hash mode #99902\n" .
    "  Name................: Fake Salted Mode\n" .
    "  Slow.Hash...........: Yes\n" .
    "  Salt.Type...........: Generic\n" .
    "  Example.Hash.Format.: plain\n" .
    "  Example.Hash........: 3edde1eb9e6679ccbc1ff3c417e8a475a2d2e279:7724368582277760\n" .
    "  Example.Pass........: hashcat\n" .
    "\n" .
    "Hash mode #99903\n" .
    "  Name................: Fake Mode Three\n" .
    "  Slow.Hash...........: Yes\n" .
    "  Salt.Type...........: Embedded\n" .
    "  Example.Hash.Format.: plain\n" .
    '  Example.Hash........: $1$38652870$DUjsu4TTlTsOe/xxZ05uf/' . "\n" .
    "  Example.Pass........: hashcat\n" .
    "\n";

  // Returns the hashcat cracker binary type, creating it first when the
  // initial data does not contain it.
  private function hashcatType(): CrackerBinaryType {
    $qF = new QueryFilter(CrackerBinaryType::TYPE_NAME, CrackerUtils::HASHCAT_BINARY_TYPE, "=");
    $type = Factory::getCrackerBinaryTypeFactory()->filter([Factory::FILTER => $qF], true);
    if ($type === null) {
      $type = $this->createDatabaseObject(
          Factory::getCrackerBinaryTypeFactory(),
          new CrackerBinaryType(null, CrackerUtils::HASHCAT_BINARY_TYPE, 1)
      );
    }
    return $type;
  }

  /**
   * Builds a fake cracker binary archive: a shell script '<binaryName>.bin'
   * which echoes the given version for '--version' and the given report
   * for '--example-hashes', packed with 7z. The JSON report is echoed when
   * '--machine-readable' is passed as well, like hashcat 6.2.6 and newer
   * do, the plain report of the older versions is echoed without it.
   *
   * @param string $binaryName name of the fake binary, e.g. 'fakecracker'
   * @param string $machineReadableOutput canned '--example-hashes --machine-readable' report
   * @param string $version version the fake reports for '--version'
   * @param string|null $plainOutput canned plain '--example-hashes' report of versions before 6.2.6
   */
  private function buildFakeArchive(
      string $binaryName,
      string $machineReadableOutput,
      string $version = 'v9.9.9',
      ?string $plainOutput = null
  ): string {
    $dir = sys_get_temp_dir() . '/hashtopolis-fake-cracker-' . uniqid();
    mkdir($dir);
    $script = "#!/bin/sh\n" .
      "if [ \"\$1\" = '--version' ]; then\n" .
      "  echo '$version'\n" .
      "  exit 0\n" .
      "fi\n" .
      "if [ \"\$1\" = '--example-hashes' ] && [ \"\$2\" = '--machine-readable' ]; then\n" .
      "  cat <<'HTP_EOF'\n" . $machineReadableOutput . "HTP_EOF\n" .
      "  exit 0\n" .
      "fi\n";
    if ($plainOutput !== null) {
      $script .= "if [ \"\$1\" = '--example-hashes' ]; then\n" .
        "  cat <<'HTP_EOF'\n" . $plainOutput . "HTP_EOF\n" .
        "  exit 0\n" .
        "fi\n";
    }
    $script .= "exit 1\n";
    file_put_contents($dir . '/' . $binaryName . '.bin', $script);
    chmod($dir . '/' . $binaryName . '.bin', 0755);
    $archive = $dir . '.7z';
    exec('7z a ' . escapeshellarg($archive) . ' ' . escapeshellarg($dir) . ' > /dev/null', $out, $rc);
    $this->assertSame(0, $rc, 'packing the fake cracker archive with 7z failed');
    exec('rm -rf ' . escapeshellarg($dir));
    return $archive;
  }

  /**
   * @return BackgroundJob[] pending scan jobs of the given binary
   * @throws Exception
   */
  private function pendingScanJobs(int $binaryId): array {
    $jobs = [];
    foreach ($this->scanJobsOfBinary($binaryId) as $job) {
      if ($job->getStatus() == DBackgroundJobStatus::PENDING) {
        $jobs[] = $job;
      }
    }
    return $jobs;
  }

  /**
   * @return BackgroundJob[] all scan jobs of the given binary
   * @throws Exception
   */
  private function scanJobsOfBinary(int $binaryId): array {
    $jobs = [];
    foreach (
        Factory::getBackgroundJobFactory()->filter([
        Factory::FILTER => new QueryFilter(BackgroundJob::JOB_TYPE, DBackgroundJobType::SCAN_CRACKER, "=")
        ]) as $job
    ) {
      $payload = json_decode($job->getPayload() ?? "{}", true);
      if (($payload[CrackerBinary::CRACKER_BINARY_ID] ?? null) === $binaryId) {
        $jobs[] = $job;
      }
    }
    return $jobs;
  }

  /**
   * Deletes all scan jobs of the given binary, so tests do not leave pending
   * jobs behind which a later runner run would try to execute on the already
   * deleted test binary.
   * @throws Exception
   */
  private function cleanupScanJobs(int $binaryId): void {
    foreach ($this->scanJobsOfBinary($binaryId) as $job) {
      Factory::getBackgroundJobFactory()->delete($job);
    }
  }

  private function associatedHashtypeIds(int $binaryId): array {
    $ids = [];
    foreach (CrackerUtils::getHashtypesOfBinary($binaryId) as $hashtype) {
      $ids[] = $hashtype->getId();
    }
    sort($ids);
    return $ids;
  }

  /**
   * The binary creation validates the backend url, so the tests provide one
   * themselves instead of relying on the environment of the test run, which
   * other tests may unset.
   */
  #[Override]
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
  }

  /**
   * Removes the scan jobs and the hashtypes the test created and the local
   * archive of the test binaries, also when the test failed on the way.
   */
  #[Override]
  protected function tearDown(): void {
    try {
      foreach ($this->testBinaryIds as $binaryId) {
        $this->cleanupScanJobs($binaryId);
        // remove leftover local archives of binaries the test did not clean up
        foreach (glob(CrackerUtils::getCrackersPath() . $binaryId . '_*') ?: [] as $path) {
          unlink($path);
        }
      }
      $this->testBinaryIds = [];
      foreach ($this->scanHashtypeIds as $hashtypeId) {
        $hashtype = Factory::getHashTypeFactory()->get($hashtypeId);
        if ($hashtype !== null) {
          Factory::getHashTypeFactory()->delete($hashtype);
        }
      }
    }
    finally {
      try {
        parent::tearDown();
      }
      finally {
        if ($this->savedBackendUrl === false) {
          putenv('HASHTOPOLIS_BACKEND_URL');
        }
        else {
          putenv('HASHTOPOLIS_BACKEND_URL=' . $this->savedBackendUrl);
        }
      }
    }
  }

  private function trackBinary(\Hashtopolis\dba\models\CrackerBinary $binary): void {
    $this->testBinaryIds[] = $binary->getId();
  }

  /**
   * Full run: creating a hashcat binary queues a scan, the scan populates
   * the associations from the mode report of the binary and creates
   * hashtypes for modes which do not exist yet.
   *
   * @throws Exception
   */
  public function testScanPopulatesAssociationsAndCreatesHashtypes(): void {
    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    // until the scan ran, the binary has no associations, but the scan is queued
    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $jobs = $this->pendingScanJobs($binary->getId());
    $this->assertCount(1, $jobs);

    BackgroundJobRunner::run();

    $job = Factory::getBackgroundJobFactory()->get($jobs[0]->getId());
    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $this->assertSame(0, $job->getExitCode());

    // mode 0 exists already, the two fake modes were created
    $this->assertEquals([0, 99901, 99902], $this->associatedHashtypeIds($binary->getId()));
    $created = Factory::getHashTypeFactory()->get(99901);
    $this->assertNotNull($created);
    $this->assertSame('Fake Mode One', $created->getDescription());
    // the flags of the mode report are taken over on creation
    $this->assertSame(0, $created->getIsSalted());
    $this->assertSame(0, $created->getIsSlowHash());
    $salted = Factory::getHashTypeFactory()->get(99902);
    $this->assertNotNull($salted);
    $this->assertSame('Fake Salted Mode', $salted->getDescription());
    // only a generic salt counts as salted, and the slow-hash flag is taken
    // over from the report
    $this->assertSame(1, $salted->getIsSalted());
    $this->assertSame(1, $salted->getIsSlowHash());

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * An archive which only ships the binary under its bitness suffixed name
   * — the layout hashcat used up to 5.1.0 — is scanned as well. An agent
   * falls back to that name when the plain one is missing, so such a binary
   * runs on an agent and the scan must not fail on it.
   *
   * @throws Exception
   */
  public function testScanFindsBitness64SuffixedBinary(): void {
    $this->assertBitnessSuffixedBinaryIsScanned('64');
  }

  /**
   * The 32 bit variant of the suffixed name is accepted as well, so an
   * archive of a 32 bit build does not fail the scan either.
   *
   * @throws Exception
   */
  public function testScanFindsBitness32SuffixedBinary(): void {
    $this->assertBitnessSuffixedBinaryIsScanned('32');
  }

  /**
   * Scans a binary configured with the plain base name 'fakecracker' whose
   * archive only contains 'fakecracker<bitness>.bin', and asserts the scan
   * found it and populated the associations.
   *
   * @param string $bitness bitness suffix of the name in the archive, '64' or '32'
   * @throws Exception
   */
  private function assertBitnessSuffixedBinaryIsScanned(string $bitness): void {
    $archive = $this->buildFakeArchive('fakecracker' . $bitness, self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    $jobs = $this->pendingScanJobs($binary->getId());
    $this->assertCount(1, $jobs);

    BackgroundJobRunner::run();

    $job = Factory::getBackgroundJobFactory()->get($jobs[0]->getId());
    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $this->assertSame(0, $job->getExitCode());
    // the report of the binary was read, so the associations are populated
    $this->assertEquals([0, 99901, 99902], $this->associatedHashtypeIds($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * An archive which contains no binary under any of the accepted names
   * fails the scan, and the message names the filenames which were looked
   * for, so the configured base name can be corrected.
   *
   * @throws Exception
   */
  public function testScanOfMissingBinaryReportsTriedNames(): void {
    // the archive ships 'somethingelse.bin', which none of the candidates of
    // the configured name 'fakecracker' matches
    $archive = $this->buildFakeArchive('somethingelse', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    BackgroundJobRunner::run();

    $jobs = $this->scanJobsOfBinary($binary->getId());
    $this->assertSame(DBackgroundJobStatus::FAILED, $jobs[0]->getStatus(), $jobs[0]->getResultMessage());
    $this->assertSame(-1, $jobs[0]->getExitCode());
    $message = $jobs[0]->getResultMessage();
    $this->assertStringContainsString('fakecracker.bin', $message);
    $this->assertStringContainsString('fakecracker64.bin', $message);
    $this->assertStringContainsString('fakecracker32.bin', $message);
    // nothing was associated
    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * A hashcat version before 6.2.6 does not print a JSON report with
   * '--machine-readable': the scan reads the plain text report without the
   * flag and takes the salt and slow-hash details of the modes from it.
   *
   * @throws Exception
   */
  public function testScanOfPreMachineReadableHashcatParsesPlainOutput(): void {
    $archive = $this->buildFakeArchive('fakecracker', '', 'v6.2.5', self::PLAIN_MODES_OUTPUT);
    $binary = CrackerUtils::createBinaryFromUpload(
        '6.2.5',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);
    $jobs = $this->pendingScanJobs($binary->getId());
    $this->assertCount(1, $jobs);

    BackgroundJobRunner::run();

    $job = Factory::getBackgroundJobFactory()->get($jobs[0]->getId());
    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $this->assertSame(0, $job->getExitCode());
    // the scan reports the version it detected
    $this->assertStringContainsString('hashcat 6.2.5', $job->getResultMessage());

    $this->assertEquals([0, 99901, 99902, 99903], $this->associatedHashtypeIds($binary->getId()));
    $created = Factory::getHashTypeFactory()->get(99901);
    $this->assertNotNull($created);
    $this->assertSame('Fake Mode One', $created->getDescription());
    $this->assertSame(0, $created->getIsSalted());
    $this->assertSame(0, $created->getIsSlowHash());
    $salted = Factory::getHashTypeFactory()->get(99902);
    $this->assertNotNull($salted);
    $this->assertSame('Fake Salted Mode', $salted->getDescription());
    // only a generic salt counts as salted, the slow-hash flag is taken
    // over from the 'Slow.Hash' line
    $this->assertSame(1, $salted->getIsSalted());
    $this->assertSame(1, $salted->getIsSlowHash());
    $embedded = Factory::getHashTypeFactory()->get(99903);
    $this->assertNotNull($embedded);
    $this->assertSame(0, $embedded->getIsSalted());
    $this->assertSame(1, $embedded->getIsSlowHash());

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * Hashcat 6.0.0 to 6.1.1 do not state the salt and slow-hash properties
   * in their report: hashtypes created by their scan default to unsalted
   * fast hashes.
   *
   * @throws Exception
   */
  public function testScanOfOldHashcatCreatesHashtypesWithDefaultFlags(): void {
    $plainOutput = 'hashcat (v6.1.1) starting in autodetect mode' . "\n" .
      "\n" .
      "MODE: 0\n" .
      "TYPE: MD5\n" .
      "HASH: 8743b52063cd84097a65d1633f5c74f5\n" .
      "PASS: hashcat\n" .
      "\n" .
      "MODE: 99901\n" .
      "TYPE: Fake Salted Mode\n" .
      "HASH: 3edde1eb9e6679ccbc1ff3c417e8a475a2d2e279:7724368582277760\n" .
      "PASS: hashcat\n" .
      "\n";
    $archive = $this->buildFakeArchive('fakecracker', '', 'v6.1.1', $plainOutput);
    $binary = CrackerUtils::createBinaryFromUpload(
        '6.1.1',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    BackgroundJobRunner::run();

    $jobs = $this->scanJobsOfBinary($binary->getId());
    $this->assertSame(DBackgroundJobStatus::DONE, $jobs[0]->getStatus(), $jobs[0]->getResultMessage());
    $this->assertEquals([0, 99901], $this->associatedHashtypeIds($binary->getId()));
    $created = Factory::getHashTypeFactory()->get(99901);
    $this->assertNotNull($created);
    $this->assertSame('Fake Salted Mode', $created->getDescription());
    // the salt and slow-hash properties are not stated in the report, they default to false
    $this->assertSame(0, $created->getIsSalted());
    $this->assertSame(0, $created->getIsSlowHash());

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * A hashcat version older than 6.0.0 cannot be scanned, its report has
   * no mode details in a parseable format: the scan fails with a message
   * naming the required version.
   *
   * @throws Exception
   */
  public function testScanOfTooOldHashcatFails(): void {
    $archive = $this->buildFakeArchive('fakecracker', '', 'v5.1.0');
    $binary = CrackerUtils::createBinaryFromUpload(
        '5.1.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    BackgroundJobRunner::run();

    $jobs = $this->scanJobsOfBinary($binary->getId());
    $this->assertSame(DBackgroundJobStatus::FAILED, $jobs[0]->getStatus(), $jobs[0]->getResultMessage());
    $this->assertSame(-1, $jobs[0]->getExitCode());
    $this->assertStringContainsString('5.1.0', $jobs[0]->getResultMessage());
    $this->assertStringContainsString('6.0.0', $jobs[0]->getResultMessage());
    // nothing was associated
    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * A re-scan only applies the difference: modes the new binary version
   * dropped are removed from the associations, new ones are added, common
   * ones are kept.
   *
   * @throws Exception
   */
  public function testRescanAppliesOnlyTheDifference(): void {
    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);
    BackgroundJobRunner::run();
    $this->cleanupScanJobs($binary->getId());
    $this->assertEquals([0, 99901, 99902], $this->associatedHashtypeIds($binary->getId()));

    // replace the local archive with the second version and scan again
    $archiveV2 = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V2);
    rename($archiveV2, CrackerScanUtils::getLocalArchivePath($binary));
    CrackerUtils::checkCrackerBinary($binary->getId());
    BackgroundJobRunner::run();

    // 99901 was dropped, 99903 was added, 0 and 99902 were kept
    $this->assertEquals([0, 99902, 99903], $this->associatedHashtypeIds($binary->getId()));
    // the hashtypes themselves are not deleted by the scan
    $this->assertNotNull(Factory::getHashTypeFactory()->get(99901));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * Existing hashtypes are never altered by the scan, it only decides
   * whether the binary supports them or not.
   *
   * @throws Exception
   */
  public function testScanDoesNotAlterExistingHashtypes(): void {
    // pre-existing hashtype 99901 with values the scan would not set
    $this->createDatabaseObject(
        Factory::getHashTypeFactory(),
        new HashType(99901, 'Pre-existing Description', 1, 1)
    );

    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);
    BackgroundJobRunner::run();

    // the pre-existing hashtype got associated, but its fields are untouched
    $this->assertContains(99901, $this->associatedHashtypeIds($binary->getId()));
    $hashtype = Factory::getHashTypeFactory()->get(99901);
    $this->assertSame('Pre-existing Description', $hashtype->getDescription());
    $this->assertSame(1, $hashtype->getIsSalted());
    $this->assertSame(1, $hashtype->getIsSlowHash());

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * Binaries of a non-hashcat type are not scanned at all, their hashtypes
   * are associated manually.
   *
   * @throws Exception
   */
  public function testNonHashcatBinaryIsNotScanned(): void {
    $type = $this->createCrackerBinaryType();
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $type->getId(),
        'inline',
        base64_encode(self::SEVEN_ZIP_MAGIC . 'generic'),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertCount(0, $this->pendingScanJobs($binary->getId()));

    // deleteBinary also removes the local archive of the binary
    CrackerUtils::deleteBinary($binary->getId());
  }

  /**
   * The archive of an uploaded binary keeps the name it was stored under,
   * which contains the type name at upload time. A binary uploaded under a
   * misspelled hashcat type ('Hashcat') which the migration moved to the
   * 'hashcat' type is still scanned from its archive, the name of the
   * archive no longer matches the name composed of the current type.
   *
   * @throws Exception
   */
  public function testScanOfUploadedBinaryAfterTypeChangeFindsArchive(): void {
    $otherType = $this->createCrackerBinaryType();
    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $otherType->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->trackBinary($binary);
    $storedPath = CrackerScanUtils::getLocalArchivePath($binary);
    $this->assertFileExists($storedPath);

    // what the migration does: the binary ends up in the 'hashcat' type
    $binary = Factory::getCrackerBinaryFactory()->set($binary, CrackerBinary::CRACKER_BINARY_TYPE_ID, $this->hashcatType()->getId());
    $this->assertSame($storedPath, CrackerScanUtils::getLocalArchivePath($binary));

    CrackerUtils::checkCrackerBinary($binary->getId());
    $jobs = $this->pendingScanJobs($binary->getId());
    $this->assertCount(1, $jobs);
    BackgroundJobRunner::run();

    $job = Factory::getBackgroundJobFactory()->get($jobs[0]->getId());
    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $this->assertEquals([0, 99901, 99902], $this->associatedHashtypeIds($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * A scan job of a binary which does not exist anymore when it runs is
   * recorded as failed without crashing the runner.
   *
   * @throws Exception
   */
  public function testScanOfDeletedBinaryFailsGracefully(): void {
    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $binary = CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'fakecracker',
        $this->hashcatType()->getId(),
        'inline',
        base64_encode(file_get_contents($archive)),
        1
    );
    $this->assertGreaterThanOrEqual(1, sizeof($this->pendingScanJobs($binary->getId())));

    // delete the binary and its scan jobs before the scan runs
    $binaryId = $binary->getId();
    CrackerUtils::deleteBinary($binaryId);
    $this->cleanupScanJobs($binaryId);

    // enqueue a scan for the now missing binary directly
    BackgroundJobUtils::enqueue(
        DBackgroundJobType::SCAN_CRACKER,
        [CrackerBinary::CRACKER_BINARY_ID => $binaryId],
        null
    );
    BackgroundJobRunner::run();

    $this->assertCount(0, $this->pendingScanJobs($binaryId));
    // the failed job is recorded and did not crash the runner
    $found = false;
    foreach ($this->scanJobsOfBinary($binaryId) as $job) {
      $this->assertSame(DBackgroundJobStatus::FAILED, $job->getStatus());
      $this->assertSame(-1, $job->getExitCode());
      $found = true;
    }
    $this->assertTrue($found, 'the failed scan job was not recorded');
    $this->cleanupScanJobs($binaryId);
  }

  /**
   * The migration enqueues scans for the hashcat binaries of existing setups
   * without downloading their archive: a url-referenced binary has no local
   * copy when the scan runs, the scan job downloads it first and then
   * populates the associations.
   *
   * @throws Exception
   */
  public function testScanOfUrlBinaryDownloadsArchiveAndPopulatesAssociations(): void {
    $archive = $this->buildFakeArchive('fakecracker', self::MODES_OUTPUT_V1);
    $url = $this->serveHttpFile('cracker.7z', file_get_contents($archive));
    // the binary is created directly like the migration finds it on an
    // existing setup: url-referenced, without any local copy
    $binary = $this->createDatabaseObject(
        Factory::getCrackerBinaryFactory(),
        new CrackerBinary(null, $this->hashcatType()->getId(), '1.0.0', $url, 'fakecracker', null, 1)
    );
    $this->trackBinary($binary);

    // the scan is enqueued directly, exactly like the migration does
    BackgroundJobUtils::enqueue(
        DBackgroundJobType::SCAN_CRACKER,
        [CrackerBinary::CRACKER_BINARY_ID => $binary->getId()],
        null
    );
    $this->assertFileDoesNotExist(CrackerScanUtils::getLocalArchivePath($binary));

    BackgroundJobRunner::run();

    // the scan downloaded the archive, unpacked it and populated the associations
    $jobs = $this->scanJobsOfBinary($binary->getId());
    $this->assertCount(1, $jobs);
    $this->assertSame(DBackgroundJobStatus::DONE, $jobs[0]->getStatus(), $jobs[0]->getResultMessage());
    $this->assertSame(0, $jobs[0]->getExitCode());
    $this->assertFileExists(CrackerScanUtils::getLocalArchivePath($binary));
    $this->assertEquals([0, 99901, 99902], $this->associatedHashtypeIds($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * A scan of a url-referenced binary whose archive cannot be downloaded (the
   * download url is unreachable, e.g. on an offline server) fails with the
   * download error and does not associate anything.
   *
   * @throws Exception
   */
  public function testScanOfUrlBinaryWithUnreachableUrlFails(): void {
    // pick a port nothing listens on, the download fails immediately
    $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
    $address = stream_socket_get_name($socket, false);
    fclose($socket);
    $binary = $this->createDatabaseObject(
        Factory::getCrackerBinaryFactory(),
        new CrackerBinary(null, $this->hashcatType()->getId(), '1.0.0', 'http://' . $address . '/cracker.7z', 'fakecracker', null, 1)
    );
    $this->trackBinary($binary);
    BackgroundJobUtils::enqueue(
        DBackgroundJobType::SCAN_CRACKER,
        [CrackerBinary::CRACKER_BINARY_ID => $binary->getId()],
        null
    );

    BackgroundJobRunner::run();

    $jobs = $this->scanJobsOfBinary($binary->getId());
    $this->assertCount(1, $jobs);
    $this->assertSame(DBackgroundJobStatus::FAILED, $jobs[0]->getStatus(), $jobs[0]->getResultMessage());
    $this->assertSame(-1, $jobs[0]->getExitCode());
    $this->assertStringContainsString('Failed to download the archive from the download url', $jobs[0]->getResultMessage());
    // nothing was associated and no partial archive was left behind
    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertEquals([], glob(CrackerUtils::getCrackersPath() . $binary->getId() . '_*') ?: []);

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  /**
   * The cleanup of the scan temporary directory must not follow symlinks:
   * the directory is filled from a user-controlled archive, so a symlinked
   * directory must never be recursed into and nothing outside the cleaned
   * up directory must be deleted.
   *
   * The traversal is tested directly: the 7z version of the test container
   * rewrites symlink targets on extraction so they stay inside the unpack
   * directory, but the cleanup must be safe for any content other 7z
   * versions or tools extract.
   */
  public function testCleanupDoesNotFollowSymlinks(): void {
    // a sentinel outside the cleaned up directory must survive
    $sentinelDir = sys_get_temp_dir() . '/hashtopolis-scan-sentinel-' . uniqid();
    mkdir($sentinelDir);
    $sentinelFile = $sentinelDir . '/sentinel.txt';
    file_put_contents($sentinelFile, 'sentinel-content');

    // structure like the scan unpack directory: real subdirectories, files
    // and symlinks to a directory outside of it
    $dir = sys_get_temp_dir() . '/hashtopolis-scan-cleanup-' . uniqid();
    mkdir($dir);
    mkdir($dir . '/real');
    file_put_contents($dir . '/real/file.txt', 'real-content');
    symlink($sentinelDir, $dir . '/escape-link');
    mkdir($dir . '/inner');
    symlink($sentinelDir, $dir . '/inner/escape-link');

    $removeDirectory = new \ReflectionMethod(\Hashtopolis\inc\jobs\handlers\ScanCrackerJob::class, 'removeDirectory');
    $removeDirectory->invoke(null, $dir);

    // the whole structure including the symlinks is removed
    $this->assertFileDoesNotExist($dir);
    // the sentinel outside the directory is untouched, a traversal through
    // a symlink would have deleted its content
    $this->assertFileExists($sentinelFile);
    $this->assertSame('sentinel-content', file_get_contents($sentinelFile));

    exec('rm -rf ' . escapeshellarg($sentinelDir));
  }
}
