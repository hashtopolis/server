<?php

namespace Hashtopolis\inc\jobs;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\BackgroundJob;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\models\TaskWrapper;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\inc\defines\DBackgroundJobStatus;
use Hashtopolis\inc\defines\DBackgroundJobType;
use Hashtopolis\inc\defines\DPrince;
use Hashtopolis\inc\utils\CrackerBinaryRunner;
use Hashtopolis\inc\utils\CrackerUtils;
use Hashtopolis\inc\utils\KeyspaceUtils;
use Hashtopolis\inc\utils\TaskUtils;
use Hashtopolis\TestBase;
use Override;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * End-to-end tests of the calculate_keyspace background job. The cracker
 * binary is a fake: a shell script which answers '--keyspace' with a warning
 * line and a canned keyspace, packed into a 7z archive. When the attack
 * command contains 'fail', the fake exits with an error instead. No hashcat
 * binary is needed to run the tests.
 */
final class CalculateKeyspaceJobTest extends TestBase {
  private const FAKE_KEYSPACE = 4242;

  /** @var int[] ids of the binaries the tests created, for archive cleanup */
  private array $testBinaryIds = [];

  /** @var int[] ids of the tasks the tests created, for job cleanup */
  private array $testTaskIds = [];

  private string|false $savedBackendUrl = false;

  #[Override]
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
  }

  #[Override]
  protected function tearDown(): void {
    try {
      foreach ($this->testTaskIds as $taskId) {
        foreach ($this->keyspaceJobsOfTask($taskId) as $job) {
          Factory::getBackgroundJobFactory()->delete($job);
        }
      }
      foreach ($this->testBinaryIds as $binaryId) {
        foreach (glob(CrackerUtils::getCrackersPath() . $binaryId . '_*') ?: [] as $path) {
          unlink($path);
        }
        $unpacked = CrackerBinaryRunner::getUnpackBaseDirectory() . '/' . $binaryId;
        if (file_exists($unpacked)) {
          CrackerBinaryRunner::removeDirectory($unpacked);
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

  /**
   * Creates a cracker binary of a new, non-hashcat type (so no scan job is
   * enqueued) from a fake archive.
   *
   * @throws Exception
   */
  private function createFakeBinary(CrackerBinaryType $type): CrackerBinary {
    $dir = sys_get_temp_dir() . '/hashtopolis-fake-keyspace-' . uniqid();
    mkdir($dir);
    $script = "#!/bin/sh\n" .
      "if [ \"\$1\" != '--keyspace' ]; then\n" .
      "  exit 1\n" .
      "fi\n" .
      "case \"\$*\" in\n" .
      "  *fail*) echo 'fake cracker failed on purpose' >&2; exit 255 ;;\n" .
      "esac\n" .
      "echo 'nvmlDeviceGetFanSpeed(): Not Supported'\n" .
      "echo ''\n" .
      "echo '" . self::FAKE_KEYSPACE . "'\n";
    file_put_contents($dir . '/fakecracker.bin', $script);
    chmod($dir . '/fakecracker.bin', 0755);
    $archive = $dir . '.7z';
    exec('7z a ' . escapeshellarg($archive) . ' ' . escapeshellarg($dir) . ' > /dev/null', $out, $rc);
    $this->assertSame(0, $rc, 'packing the fake cracker archive with 7z failed');
    exec('rm -rf ' . escapeshellarg($dir));

    $binary = CrackerUtils::createBinaryFromUpload(
      '1.0.0',
      'fakecracker',
      $type->getId(),
      'inline',
      base64_encode(file_get_contents($archive)),
      1
    );
    unlink($archive);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->testBinaryIds[] = $binary->getId();
    return $binary;
  }

  /**
   * @return array{task: Task, binary: CrackerBinary, taskWrapper: TaskWrapper, user: \Hashtopolis\dba\models\User}
   * @throws Exception
   */
  private function createTaskWithFakeBinary(string $attackCmd, int $usePreprocessor = 0, int $skipKeyspace = 0): array {
    $user = $this->createUser("phpunit");
    $accessGroup = $this->createAccessGroup("phpunit");
    $this->createAccessGroupUser($user, $accessGroup);
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($accessGroup, $hashType);
    $taskWrapper = $this->createTaskWrapper($accessGroup, $hashlist);
    $type = $this->createCrackerBinaryType();
    $binary = $this->createFakeBinary($type);
    $task = $this->createDatabaseObject(
      Factory::getTaskFactory(),
      new Task(null, 'task_' . uniqid(), $attackCmd, 60, 30, 0, 0, 5, 1, '#ffffff', 0, 0, 0, $skipKeyspace, $binary->getId(), $type->getId(), $taskWrapper->getId(), 0, '', 0, 0, 0, $usePreprocessor, '')
    );
    $this->testTaskIds[] = $task->getId();
    return ['task' => $task, 'binary' => $binary, 'taskWrapper' => $taskWrapper, 'user' => $user];
  }

  /**
   * @return BackgroundJob[]
   * @throws Exception
   */
  private function keyspaceJobsOfTask(int $taskId): array {
    $jobs = [];
    $qF = new QueryFilter(BackgroundJob::JOB_TYPE, DBackgroundJobType::CALCULATE_KEYSPACE, "=");
    foreach (Factory::getBackgroundJobFactory()->filter([Factory::FILTER => $qF]) as $job) {
      $payload = json_decode($job->getPayload() ?? "{}", true);
      if (($payload[Task::TASK_ID] ?? null) === $taskId) {
        $jobs[] = $job;
      }
    }
    return $jobs;
  }

  /**
   * Enqueues the calculation for the task, runs the runner and returns the
   * finished job.
   *
   * @throws Exception
   */
  private function calculate(Task $task): BackgroundJob {
    TaskUtils::scheduleKeyspaceCalculation($task);
    $jobs = $this->keyspaceJobsOfTask($task->getId());
    $this->assertCount(1, $jobs);
    $this->assertSame(DBackgroundJobStatus::PENDING, $jobs[0]->getStatus());
    BackgroundJobRunner::run();
    return Factory::getBackgroundJobFactory()->get($jobs[0]->getId());
  }

  /**
   * @throws Exception
   */
  public function testKeyspaceIsCalculatedAndStored(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt')['task'];
    $this->assertFalse(TaskUtils::isKeyspaceKnown($task));

    $job = $this->calculate($task);

    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $task = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals(self::FAKE_KEYSPACE, $task->getKeyspace());
    $this->assertTrue(TaskUtils::isKeyspaceKnown($task));
  }

  /**
   * The unpacked binary is kept for the next calculation instead of being
   * unpacked for every task.
   *
   * @throws Exception
   */
  public function testUnpackedBinaryIsReused(): void {
    $created = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt');
    $this->calculate($created['task']);
    $unpacked = CrackerBinaryRunner::getUnpackBaseDirectory() . '/' . $created['binary']->getId();
    $this->assertDirectoryExists($unpacked);
    $sentinel = $unpacked . '/sentinel';
    touch($sentinel);

    $this->assertSame($unpacked, CrackerBinaryRunner::getUnpackedDirectory($created['binary']));
    $this->assertFileExists($sentinel);
  }

  /**
   * @throws Exception
   */
  public function testFailedCalculationLeavesKeyspaceUnknown(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# fail.txt')['task'];

    $job = $this->calculate($task);

    $this->assertSame(DBackgroundJobStatus::FAILED, $job->getStatus());
    $this->assertStringContainsString('fake cracker failed on purpose', $job->getResultMessage());
    $task = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals(0, $task->getKeyspace());
    $this->assertFalse(TaskUtils::isKeyspaceKnown($task));
  }

  /**
   * @throws Exception
   */
  public function testRejectedOptionFailsWithoutRunningTheBinary(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt -o found.txt')['task'];

    $job = $this->calculate($task);

    $this->assertSame(DBackgroundJobStatus::FAILED, $job->getStatus());
    $this->assertStringContainsString("'-o'", $job->getResultMessage());
    $this->assertEquals(0, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
  }

  /**
   * @throws Exception
   */
  public function testPreprocessorTaskGetsPrinceKeyspace(): void {
    $task = $this->createTaskWithFakeBinary('#HL#', 1)['task'];

    $job = $this->calculate($task);

    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $this->assertEquals(DPrince::PRINCE_KEYSPACE, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
  }

  /**
   * A task which already has a keyspace gets no job, and a job for it does
   * not touch the keyspace.
   *
   * @throws Exception
   */
  public function testKnownKeyspaceIsNotRecalculated(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt')['task'];
    $task = Factory::getTaskFactory()->set($task, Task::KEYSPACE, 77);

    TaskUtils::scheduleKeyspaceCalculation($task);
    $this->assertCount(0, $this->keyspaceJobsOfTask($task->getId()));

    $handler = new handlers\CalculateKeyspaceJob();
    $result = $handler->execute(new BackgroundJob(null, DBackgroundJobType::CALCULATE_KEYSPACE, '{}', 1, null, time(), null, null, null, null), [Task::TASK_ID => $task->getId()]);
    $this->assertSame(0, $result->getExitCode());
    $this->assertEquals(77, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
  }

  /**
   * A calculation counts as scheduled while its job is pending or running,
   * not anymore once it finished.
   *
   * @throws Exception
   */
  public function testCalculationIsScheduledUntilItsJobFinished(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt')['task'];
    $this->assertFalse(KeyspaceUtils::isCalculationScheduled($task));

    TaskUtils::scheduleKeyspaceCalculation($task);
    $this->assertTrue(KeyspaceUtils::isCalculationScheduled($task));

    $job = $this->keyspaceJobsOfTask($task->getId())[0];
    Factory::getBackgroundJobFactory()->set($job, BackgroundJob::STATUS, DBackgroundJobStatus::RUNNING);
    $this->assertTrue(KeyspaceUtils::isCalculationScheduled($task));

    Factory::getBackgroundJobFactory()->set($job, BackgroundJob::STATUS, DBackgroundJobStatus::FAILED);
    $this->assertFalse(KeyspaceUtils::isCalculationScheduled($task));
  }

  /**
   * A keyspace calculated for an attack command which was changed meanwhile
   * is discarded.
   *
   * @throws Exception
   */
  public function testOutdatedKeyspaceIsDiscarded(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt')['task'];
    Factory::getTaskFactory()->set($task, Task::ATTACK_CMD, '-a 0 #HL# other.txt');

    // $task still carries the command the calculation was done for
    $this->assertFalse(KeyspaceUtils::storeKeyspace($task, 1234));
    $this->assertEquals(0, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
  }

  /**
   * A skip value larger than the calculated keyspace deactivates the task.
   *
   * @throws Exception
   */
  public function testSkipLargerThanKeyspaceDeactivatesTask(): void {
    $task = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt', 0, self::FAKE_KEYSPACE + 1)['task'];

    $job = $this->calculate($task);

    $this->assertSame(DBackgroundJobStatus::DONE, $job->getStatus(), $job->getResultMessage());
    $task = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals(self::FAKE_KEYSPACE, $task->getKeyspace());
    $this->assertEquals(0, $task->getPriority());
  }

  /**
   * Purging a task resets its keyspace and enqueues the calculation again.
   *
   * @throws Exception
   */
  public function testPurgeEnqueuesRecalculation(): void {
    $created = $this->createTaskWithFakeBinary('-a 0 #HL# words.txt');
    $task = $created['task'];
    $this->calculate($task);
    $this->assertEquals(self::FAKE_KEYSPACE, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
    foreach ($this->keyspaceJobsOfTask($task->getId()) as $job) {
      Factory::getBackgroundJobFactory()->delete($job);
    }

    TaskUtils::purgeTask($task->getId(), $created['user']);

    $this->assertEquals(0, Factory::getTaskFactory()->get($task->getId())->getKeyspace());
    $jobs = $this->keyspaceJobsOfTask($task->getId());
    $this->assertCount(1, $jobs);
    $this->assertSame(DBackgroundJobStatus::PENDING, $jobs[0]->getStatus());
  }
}
