<?php

namespace Hashtopolis\inc\utils;

use Exception;
use Hashtopolis\dba\ContainFilter;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\Assignment;
use Hashtopolis\dba\models\BackgroundJob;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\dba\UpdateSet;
use Hashtopolis\inc\defines\DBackgroundJobStatus;
use Hashtopolis\inc\defines\DBackgroundJobType;
use Hashtopolis\inc\defines\DConfig;
use Hashtopolis\inc\defines\DDirectories;
use Hashtopolis\inc\defines\DLogEntry;
use Hashtopolis\inc\defines\DLogEntryIssuer;
use Hashtopolis\inc\defines\DPrince;
use Hashtopolis\inc\defines\DServerLog;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\SConfig;
use Hashtopolis\inc\Util;

/**
 * Calculates the keyspace of tasks on the server.
 *
 * A task with a keyspace of 0 is not ready to be worked on: agents only pick
 * up tasks whose keyspace is known. The keyspace is calculated by the
 * calculate_keyspace background job (CalculateKeyspaceJob), which runs the
 * cracker binary of the task with '--keyspace' the same way the agents did
 * before: the hashlist alias is dropped from the attack command, the files
 * of the command are resolved in the files directory and the hash-type of
 * the hashlist is passed.
 *
 * The attack command is user input, but here it runs on the server: options
 * which write files, load code or start servers are rejected, and so are
 * absolute paths and paths escaping the working directory.
 */
class KeyspaceUtils {
  /** Timeout of a single '--keyspace' invocation in seconds. */
  public const KEYSPACE_TIMEOUT = 1800;

  /**
   * Long options which are rejected in an attack command whose keyspace is
   * calculated on the server, because they write files, read or write
   * sessions, or start a server. getopt_long() also accepts unambiguous
   * prefixes of a long option, so an option is rejected as well when it is a
   * prefix of one of these.
   */
  private const DENIED_LONG_OPTIONS = [
    '--outfile',
    '--outfile-check-dir',
    '--potfile-path',
    '--session',
    '--restore',
    '--restore-file-path',
    '--induction-dir',
    '--debug-file',
    '--brain-server',
    '--brain-server-timer',
  ];

  /**
   * Prefixes of long options which are rejected whatever follows them: the
   * bridge parameters of hashcat 7 configure code which hashcat loads.
   */
  private const DENIED_LONG_OPTION_PREFIXES = [
    '--bridge',
  ];

  /** Short options which are rejected, see DENIED_LONG_OPTIONS: '-o' is the short form of '--outfile'. */
  private const DENIED_SHORT_OPTIONS = ['o'];

  /**
   * Short options of hashcat which take a value. In a group of short
   * options ('-Oa3') everything after one of these is its value, not more
   * options.
   */
  private const SHORT_OPTIONS_WITH_VALUE = 'marjkgotdDnuTcpsl1234wY';

  /**
   * Builds the arguments of the '--keyspace' invocation of hashcat for the
   * given attack command, the way the agents built it: '--keyspace --quiet',
   * the attack command without the hashlist alias, the hash-type and, for
   * brain tasks, '-S', as the slow candidates mode changes the keyspace.
   * Every part of the command which names a file of the files directory
   * (on its own or as the value of 'option=value') is replaced by its full
   * path.
   *
   * @param string $attackCmd attack command of the task
   * @param string $hashlistAlias alias of the hashlist in attack commands, e.g. '#HL#'
   * @param int $hashTypeId hash-type of the hashlist of the task
   * @param bool $useBrain whether the task runs with hashcat brain
   * @param string $filesDir directory the files of the server are stored in
   * @return array<string> arguments for the cracker binary
   * @throws HTException when the attack command contains a rejected option or path
   */
  public static function buildArguments(string $attackCmd, string $hashlistAlias, int $hashTypeId, bool $useBrain, string $filesDir): array {
    $args = ['--keyspace', '--quiet'];
    foreach (preg_split('/\s+/', trim($attackCmd), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
      if ($part === $hashlistAlias) {
        continue;
      }
      self::assertAllowedOption($part);
      $args[] = self::resolveFiles($part, $filesDir);
    }
    $args[] = '--hash-type=' . $hashTypeId;
    if ($useBrain) {
      $args[] = '-S';
    }
    return $args;
  }

  /**
   * Reads the keyspace from the output of a '--keyspace' invocation: the
   * last line which is a plain number. Warnings printed before it are
   * skipped.
   *
   * @param string $output stdout of the invocation
   * @return int the keyspace
   * @throws HTException when the output contains no keyspace, or one which is 0 or too large to be stored
   */
  public static function parseKeyspace(string $output): int {
    $keyspace = null;
    foreach (preg_split('/\r?\n/', $output) ?: [] as $line) {
      $line = trim($line);
      if ($line !== '' && ctype_digit($line)) {
        $keyspace = $line;
      }
    }
    if ($keyspace === null) {
      throw new HTException("The cracker did not report a keyspace!");
    }
    $keyspace = ltrim($keyspace, '0');
    if ($keyspace === '') {
      throw new HTException("The cracker reported a keyspace of 0, the task has nothing to work on!");
    }
    if (strlen($keyspace) > strlen((string)PHP_INT_MAX) || (strlen($keyspace) == strlen((string)PHP_INT_MAX) && strcmp($keyspace, (string)PHP_INT_MAX) > 0)) {
      throw new HTException("The keyspace $keyspace is too large to be stored by the server!");
    }
    return (int)$keyspace;
  }

  /**
   * Calculates the keyspace of the given task by running its cracker binary
   * on the server. Tasks using a preprocessor are not run, they get the
   * fixed DPrince::PRINCE_KEYSPACE, as their keyspace cannot be calculated
   * without the preprocessor binary.
   *
   * @return int the keyspace
   * @throws HTException when the keyspace cannot be calculated
   * @throws Exception
   */
  public static function calculateKeyspace(Task $task): int {
    if ($task->getUsePreprocessor()) {
      return DPrince::PRINCE_KEYSPACE;
    }

    $binary = Factory::getCrackerBinaryFactory()->get($task->getCrackerBinaryId());
    if ($binary === null) {
      throw new HTException("The cracker binary " . $task->getCrackerBinaryId() . " of the task does not exist!");
    }
    $taskWrapper = Factory::getTaskWrapperFactory()->get($task->getTaskWrapperId());
    $hashlist = ($taskWrapper === null) ? null : Factory::getHashlistFactory()->get($taskWrapper->getHashlistId());
    if ($hashlist === null) {
      throw new HTException("The hashlist of the task does not exist!");
    }
    // same condition as in GetTaskAction, which tells the agent to use brain;
    // preprocessor tasks were already handled above
    $useBrain = $hashlist->getBrainId() && !$task->getForcePipe();

    $args = self::buildArguments(
      $task->getAttackCmd(),
      SConfig::getInstance()->getVal(DConfig::HASHLIST_ALIAS),
      $hashlist->getHashTypeId(),
      (bool)$useBrain,
      Factory::getStoredValueFactory()->get(DDirectories::FILES)->getVal()
    );

    $unpackDir = CrackerBinaryRunner::getUnpackedDirectory($binary);
    $binaryPath = CrackerBinaryRunner::requireExecutable($unpackDir, $binary->getBinaryName());
    // the agents run the binary from its own directory as well, relative
    // paths of the attack command (e.g. 'rules/best66.rule') resolve the same.
    // No '--cache-path' is passed yet, so hashcat keeps its cache in its own
    // default location; sharing the cache path of the agents is a separate step.
    $output = CrackerBinaryRunner::runBinary($binaryPath, $args, self::KEYSPACE_TIMEOUT, dirname($binaryPath));
    return self::parseKeyspace($output);
  }

  /**
   * Whether a keyspace calculation of the given task is already scheduled,
   * i.e. a calculate_keyspace job for it is pending or running.
   *
   * @throws Exception
   */
  public static function isCalculationScheduled(Task $task): bool {
    // the payload is a json column, which cannot be compared the same way on
    // MySQL and PostgreSQL: the few unfinished jobs are filtered here instead
    $jobs = Factory::getBackgroundJobFactory()->filter([
      Factory::FILTER => [
        new QueryFilter(BackgroundJob::JOB_TYPE, DBackgroundJobType::CALCULATE_KEYSPACE, "="),
        new ContainFilter(BackgroundJob::STATUS, [DBackgroundJobStatus::PENDING, DBackgroundJobStatus::RUNNING]),
      ],
    ]);
    foreach ($jobs as $job) {
      $payload = json_decode($job->getPayload() ?? "{}", true);
      if (is_array($payload) && ($payload[Task::TASK_ID] ?? null) === $task->getId()) {
        return true;
      }
    }
    return false;
  }

  /**
   * Stores the calculated keyspace of the task. It is only stored when the
   * task still has no keyspace and still has the attack command it was
   * calculated for, so a calculation which got outdated meanwhile (e.g. by a
   * change of the attack command) never overwrites a newer state. When the
   * skip value of the task exceeds the keyspace, the task is deactivated.
   *
   * @param Task $task the task as it was when the calculation started
   * @param int $keyspace the calculated keyspace, greater than 0
   * @return bool true when the keyspace was stored
   * @throws Exception
   */
  public static function storeKeyspace(Task $task, int $keyspace): bool {
    $stored = Factory::getTaskFactory()->compareAndSet(
      $task,
      [
        new QueryFilter(Task::KEYSPACE, 0, "="),
        new QueryFilter(Task::ATTACK_CMD, $task->getAttackCmd(), "="),
      ],
      [new UpdateSet(Task::KEYSPACE, $keyspace)]
    );
    if (!$stored) {
      return false;
    }
    $task = Factory::getTaskFactory()->get($task->getId());
    if ($task !== null) {
      self::checkSkipKeyspace($task);
    }
    return true;
  }

  /**
   * Deactivates a task whose skip value is larger than its keyspace: it
   * cannot be worked on. Its priority is set to 0 and all agents are
   * unassigned from it.
   *
   * @throws Exception
   */
  public static function checkSkipKeyspace(Task $task): void {
    if ($task->getSkipKeyspace() > $task->getKeyspace() && $task->getKeyspace() != DPrince::PRINCE_KEYSPACE) {
      DServerLog::log(DServerLog::ERROR, 'Task skip value is too high, putting task inactive!', [$task]);
      Factory::getTaskFactory()->set($task, Task::PRIORITY, 0);
      $qF = new QueryFilter(Assignment::TASK_ID, $task->getId(), '=');
      Factory::getAssignmentFactory()->massDeletion([Factory::FILTER => $qF]);
      Util::createLogEntry(DLogEntryIssuer::API, 'server', DLogEntry::ERROR, 'Task with ID ' . $task->getId() . ' has set a skip value which is too high for its keyspace!');
    }
  }

  /**
   * @throws HTException when the part of the attack command is an option which is rejected
   */
  private static function assertAllowedOption(string $part): void {
    if (str_starts_with($part, '--')) {
      $name = strtolower(explode('=', $part, 2)[0]);
      if ($name === '--') {
        return;
      }
      foreach (self::DENIED_LONG_OPTION_PREFIXES as $prefix) {
        if (str_starts_with($name, $prefix)) {
          throw new HTException("The option '$name' is not allowed in the attack command!");
        }
      }
      foreach (self::DENIED_LONG_OPTIONS as $denied) {
        if (str_starts_with($denied, $name)) {
          throw new HTException("The option '$name' is not allowed in the attack command!");
        }
      }
    }
    else if (str_starts_with($part, '-') && strlen($part) > 1) {
      // a group of short options, the first one taking a value ends the group
      for ($i = 1; $i < strlen($part); $i++) {
        $option = $part[$i];
        if (in_array($option, self::DENIED_SHORT_OPTIONS, true)) {
          throw new HTException("The option '-$option' is not allowed in the attack command!");
        }
        if (str_contains(self::SHORT_OPTIONS_WITH_VALUE, $option)) {
          break;
        }
      }
    }
    self::assertAllowedPath(str_contains($part, '=') ? explode('=', $part, 2)[1] : $part);
  }

  /**
   * @throws HTException when the value is an absolute path or escapes the working directory
   */
  private static function assertAllowedPath(string $value): void {
    if (str_starts_with($value, '/') || str_starts_with($value, '\\') || str_starts_with($value, '~')) {
      throw new HTException("Absolute paths are not allowed in the attack command: '$value'");
    }
    foreach (preg_split('#[/\\\\]#', $value) ?: [] as $segment) {
      if ($segment === '..') {
        throw new HTException("Paths leaving the working directory are not allowed in the attack command: '$value'");
      }
    }
  }

  /**
   * Replaces a part of the attack command which names a file of the files
   * directory, on its own or as the value of 'option=value', by the full path
   * of the file.
   */
  private static function resolveFiles(string $part, string $filesDir): string {
    $filesDir = rtrim($filesDir, '/');
    if (is_file($filesDir . '/' . $part)) {
      return $filesDir . '/' . $part;
    }
    if (str_contains($part, '=')) {
      [$key, $value] = explode('=', $part, 2);
      if ($value !== '' && is_file($filesDir . '/' . $value)) {
        return $key . '=' . $filesDir . '/' . $value;
      }
    }
    return $part;
  }
}
