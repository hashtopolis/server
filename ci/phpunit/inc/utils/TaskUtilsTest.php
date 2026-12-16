<?php

namespace Hashtopolis\inc\utils;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\AccessGroupAgent;
use Hashtopolis\dba\models\Agent;
use Hashtopolis\dba\models\Assignment;
use Hashtopolis\dba\models\Chunk;
use Hashtopolis\dba\models\CrackerBinaryHashtype;
use Hashtopolis\dba\models\Hashlist;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\models\TaskWrapper;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\defines\DTaskTypes;
use Hashtopolis\TestBase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once(dirname(__FILE__) . '/../../TestBase.php');

final class TaskUtilsTest extends TestBase {
  protected function setUp(): void {
    parent::setUp();
  }

  /**
   * Test editing the notes of a task.
   *
   * @return void
   * @throws Exception
   */
  public function testEditNotes(): void {
    $taskObjects = $this->createTaskHelper();

    TaskUtils::editNotes($taskObjects["task"]->getId(), 'task note', $taskObjects["user"]);

    $taskUpdated = Factory::getTaskFactory()->get($taskObjects["task"]->getId());
    $this->assertEquals('task note', $taskUpdated->getNotes());
  }

  /**
   * Test the status calculation of a task.
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatus(): void {
    $taskObjects = $this->createTaskHelper();
    $this->assertEquals(2, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * A task with a recently dispatched, incomplete chunk is running (status 1).
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatusRunning(): void {
    $taskObjects = $this->createTaskHelper();
    $agent = $this->createAgent('phpunit');
    $this->createChunk($taskObjects["task"], $agent, 0);

    $this->assertEquals(1, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * An archived task that is idle (no running chunks) should be skipped (status 4).
   * archiveTask() archives both the task and its taskWrapper.
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatusSkippedWhenTaskArchived(): void {
    $taskObjects = $this->createTaskHelper();
    TaskUtils::archiveTask($taskObjects["task"]->getId(), $taskObjects["user"]);

    $this->assertEquals(4, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * A task whose taskWrapper is archived (but the task itself is not) should
   * also be skipped (status 4) when idle.
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatusSkippedWhenOnlyTaskWrapperArchived(): void {
    $taskObjects = $this->createTaskHelper();
    Factory::getTaskWrapperFactory()->set($taskObjects["taskWrapper"], TaskWrapper::IS_ARCHIVED, 1);

    $this->assertEquals(4, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * An archived task that has a running chunk should still be running (status 1),
   * not skipped — the archived check only applies when the task is idle.
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatusRunningNotSkippedWhenArchived(): void {
    $taskObjects = $this->createTaskHelper();
    $agent = $this->createAgent('phpunit');
    $this->createChunk($taskObjects["task"], $agent, 0);
    TaskUtils::archiveTask($taskObjects["task"]->getId(), $taskObjects["user"]);

    $this->assertEquals(1, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * An archived task that is fully completed (keyspace reached) should be
   * completed (status 3), not skipped — the archived check only applies to
   * idle tasks.
   *
   * @return void
   * @throws Exception
   */
  public function testGetStatusCompletedNotSkippedWhenArchived(): void {
    $taskObjects = $this->createTaskHelper();

    $agent = $this->createAgent('phpunit');
    $chunk = $this->createChunk($taskObjects["task"], $agent, 0);
    Factory::getChunkFactory()->mset($chunk, [Chunk::CHECKPOINT => 100, Chunk::PROGRESS => 10000]);
    Factory::getTaskFactory()->set($taskObjects["task"], Task::KEYSPACE, 100);

    TaskUtils::archiveTask($taskObjects["task"]->getId(), $taskObjects["user"]);

    $this->assertEquals(3, TaskUtils::getStatus($taskObjects["task"]));
  }

  /**
   * Test the deletion of archived tasks.
   *
   * @return void
   * @throws Exception
   */
  /*public function testDeleteArchived(): void {
    $this->task1->setIsArchived(1);

    //TODO filter for specific user too on $numberOfArchivedTasks and $numberOfArchivedTasksUpdated
    $numberOfArchivedTasks = Factory::getTaskFactory()->filter(['isArchived' => true, ]);

    TaskUtil::deleteArchived($this->user1);
    $numberOfArchivedTasksUpdated = Factory::getTaskFactory()->filter(['isArchived' => true, ]);

    $this->assertEquals(0, $numberOfArchivedTasksUpdated);
    $this->assertNotEquals($numberOfArchivedTasks, $numberOfArchivedTasksUpdated);
  }*/

  /**
   * Test changing the attack command.
   *
   * @return void
   * @throws Exception
   */
  public function testChangeAttackCmd(): void {
    $taskObjects = $this->createTaskHelper();
    TaskUtils::changeAttackCmd($taskObjects["task"]->getId(), '#HL# custom attack cmd', $taskObjects["user"]);

    $taskUpdated = Factory::getTaskFactory()->get($taskObjects["task"]->getId());
    $this->assertEquals('#HL# custom attack cmd', $taskUpdated->getAttackCmd());
  }

  /**
   * Test archiving a supertask.
   *
   * @return void
   * @throws Exception
   */
  /*public function testArchiveSupertask(): void {
    $supertask;
    $supertaskWrapper;
    $user;

    TaskUtils::archiveSupertask($supertask->getId(), $user);

    //TODO filter all task wrappers with the id of the $supertaskWrapper (using taskfactory?) and check if they're archived

    $supertaskWrapperUpdated = Factory::getTaskWrapperFactory()->get($supertaskWrapper);
    $this->assertEquals(1, $supertaskWrapperUpdated->getIsArchived());
  }*/

  /**
   * Test archiving a task.
   *
   * @return void
   * @throws Exception
   */
  public function testArchiveTask(): void {
    $taskObjects = $this->createTaskHelper();
    TaskUtils::archiveTask($taskObjects["task"]->getId(), $taskObjects["user"]);

    $taskWrapperUpdated = TaskUtils::getTaskWrapper($taskObjects["task"]->getTaskWrapperId(), $taskObjects["user"]);
    $this->assertEquals(1, $taskWrapperUpdated->getIsArchived());

    $taskUpdated = Factory::getTaskFactory()->get($taskObjects["task"]->getId());
    $this->assertEquals(1, $taskUpdated->getIsArchived());
  }

  /**
   * Test toggle of archiving a normal task and a supertask.
   *
   * @return void
   * @throws Exception
   */
  /*public function testToggleArchiveTask(): void {
    $task;
    $taskTaskWrapper;
    $supertask;
    $supertaskWrapper;
    $user;

    //Archive task
    TaskUtils::toggleArchiveTask($task->getId(), 1, $user);

    $taskWrapperUpdated = TaskUtils::getTaskWrapper($task->getTaskWrapperId(), $user);
    $this->assertEquals(1, $taskWrapperUpdated->getIsArchived());

    $taskUpdated = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals(1, $taskUpdated->getIsArchived());


    //Un-archive task again
    TaskUtils::toggleArchiveTask($task->getId(), 0, $user);

    $taskWrapperUpdated = TaskUtils::getTaskWrapper($task->getTaskWrapperId(), $user);
    $this->assertEquals(0, $taskWrapperUpdated->getIsArchived());

    $taskUpdated = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals(0, $taskUpdated->getIsArchived());


    //Archive supertask
    TaskUtils::toggleArchiveTask($supertask->getId(), 1, $user);

    //TODO filter all task wrappers with the id of the $supertaskWrapper (using taskfactory?) and check if they're archived

    $supertaskWrapperUpdated = Factory::getTaskWrapperFactory()->get($supertaskWrapper);
    $this->assertEquals(1, $supertaskWrapperUpdated->getIsArchived());


    //Un-archive supertask again
    TaskUtils::toggleArchiveTask($supertask->getId(), 0, $user);

    //TODO filter all task wrappers with the id of the $supertaskWrapper (using taskfactory?) and check if they're archived

    $supertaskWrapperUpdated = Factory::getTaskWrapperFactory()->get($supertaskWrapper);
    $this->assertEquals(0, $supertaskWrapperUpdated->getIsArchived());
  }*/

  /**
   * Test renaming a running supertask.
   *
   * @return void
   * @throws Exception
   */
  /*public function testRenameSupertask(): void {
    $supertask;
    $supertaskWrapper;
    $user;

    TaskUtils::renameSupertask($supertaskWrapper->getId(), 'custom new supertask name', $user);

    $supertaskWrapperUpdated = TaskUtils::getTaskWrapper($supertaskWrapper->getId(), $user);
    $this->assertEquals('custom new supertask name', $supertaskWrapperUpdated->getTaskWrapperName());
  }*/


  /**
   * Test getting the task of wrapper.
   *
   * @return void
   * @throws Exception
   */
  public function testGetTaskOfWrapper(): void {
    $taskObjects = $this->createTaskHelper();
    $this->assertEquals($taskObjects["task"]->getId(), TaskUtils::getTaskOfWrapper($taskObjects["taskWrapper"]->getId())->getId());
  }

  /**
   * Test getting tasks of wrapper.
   *
   * @return void
   * @throws Exception
   */
  /*public function testGetTasksOfWrapper(): void {
    //TODO create supertask
    $this->assertEquals(2, count(TaskUtils::getTasksOfWrapper($this->taskWrapper1->getId())));
  }*/

  /**
   * Test getting task wrappers for a user.
   *
   * @return void
   * @throws Exception
   */
  /*public function testGetTaskWrappersForUser(): void {
    $taskObjects = $this->createTaskHelper();
    $taskObjects2 = $this->createTaskHelper();

    $taskObjects2["taskWrapper"]->setAccessGroupId($taskObjects["accessGroup"]->getId());
    //$this->createAccessGroupUser($taskObjects2["user"], $taskObjects["accessGroup"]);

    //var_dump($taskObjects);
    //var_dump($taskObjects2);

    $this->assertEquals(2, count(TaskUtils::getTaskWrappersForUser($taskObjects["user"])));
  }*/


  /**
   * Test setting the CPU only flag for a task.
   *
   * @return void
   * @throws Exception
   */
  public function testSetCpuTask(): void {
    $taskObjects = $this->createTaskHelper();

    //Set to CPU-only
    TaskUtils::setCpuTask($taskObjects["task"]->getId(), 1, $taskObjects["user"]);
    $taskUpdated = Factory::getTaskFactory()->get($taskObjects["task"]->getId());
    $this->assertEquals(1, $taskUpdated->getIsCpuTask());

    //Set to use GPU and CPU
    TaskUtils::setCpuTask($taskObjects["task"]->getId(), 0, $taskObjects["user"]);
    $taskUpdated = Factory::getTaskFactory()->get($taskObjects["task"]->getId());
    $this->assertEquals(0, $taskUpdated->getIsCpuTask());
  }

  /**
   * Creates the fixtures needed to create tasks directly with TaskUtils::createTask().
   *
   * @throws Exception
   */
  private function createTaskFixtures(): array {
    $user = $this->createUser("phpunitTaskUtils");
    $accessGroup = $this->createAccessGroup("phpunitTaskUtils");
    $this->createAccessGroupUser($user, $accessGroup);
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($accessGroup, $hashType);
    $crackerBinaryType = $this->createCrackerBinaryType();
    $crackerBinary = $this->createCrackerBinary($crackerBinaryType, $accessGroup->getId());
    return [
      "user" => $user,
      "hashlist" => $hashlist,
      "hashType" => $hashType,
      "crackerBinary" => $crackerBinary,
    ];
  }

  /**
   * Test that task creation is rejected when the cracker binary has hashtype
   * associations, but not for the hashtype of the hashlist.
   *
   * @return void
   * @throws Exception
   */
  public function testCreateTaskRejectsBinaryWithoutHashtypeSupport(): void {
    $fixtures = $this->createTaskFixtures();
    $otherHashType = $this->createHashType();
    $this->createDatabaseObject(
      Factory::getCrackerBinaryHashtypeFactory(),
      new CrackerBinaryHashtype(null, $fixtures["crackerBinary"]->getId(), $otherHashType->getId())
    );

    $this->expectException(HttpError::class);
    $this->expectExceptionMessage("does not support the hash type");
    TaskUtils::createTask(
      $fixtures["hashlist"]->getId(),
      "Test",
      "#HL# -a3 ?l?l?l?l",
      600,
      30,
      'speed',
      '',
      false,
      false,
      0,
      '',
      0,
      0,
      0,
      [],
      $fixtures["crackerBinary"]->getId(),
      $fixtures["user"]
    );
  }

  /**
   * Test that task creation passes for a binary without any hashtype
   * associations, its support is unknown and the check must not reject it.
   *
   * @return void
   * @throws Exception
   */
  public function testCreateTaskAllowsBinaryWithoutAssociations(): void {
    $fixtures = $this->createTaskFixtures();

    $task = TaskUtils::createTask(
      $fixtures["hashlist"]->getId(),
      "Test",
      "#HL# -a3 ?l?l?l?l",
      600,
      30,
      'speed',
      '',
      false,
      false,
      0,
      '',
      0,
      0,
      0,
      [],
      $fixtures["crackerBinary"]->getId(),
      $fixtures["user"]
    );
    $taskWrapper = Factory::getTaskWrapperFactory()->get($task->getTaskWrapperId());
    $this->assertNotNull($taskWrapper);
    // the task must be deleted before the task wrapper it belongs to, the
    // teardown deletes the registered objects in reverse registration order
    $this->registerDatabaseObject(Factory::getTaskWrapperFactory(), $taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskFactory(), $task);

    $this->assertSame($fixtures["crackerBinary"]->getId(), $task->getCrackerBinaryId());
  }

  /**
   * Test that task creation prepends --hex-salt to the attack command when
   * the hashlist has the hex salt option enabled.
   *
   * @return void
   * @throws Exception
   */
  public function testCreateTaskPrependsHexSalt(): void {
    $fixtures = $this->createTaskFixtures();
    Factory::getHashlistFactory()->set($fixtures["hashlist"], Hashlist::HEX_SALT, 1);

    $task = TaskUtils::createTask(
      $fixtures["hashlist"]->getId(),
      "Test",
      "#HL# -a3 ?l?l?l?l",
      600,
      30,
      'speed',
      '',
      false,
      false,
      0,
      '',
      0,
      0,
      0,
      [],
      $fixtures["crackerBinary"]->getId(),
      $fixtures["user"]
    );
    $taskWrapper = Factory::getTaskWrapperFactory()->get($task->getTaskWrapperId());
    $this->assertNotNull($taskWrapper);
    // the task must be deleted before the task wrapper it belongs to, the
    // teardown deletes the registered objects in reverse registration order
    $this->registerDatabaseObject(Factory::getTaskWrapperFactory(), $taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskFactory(), $task);

    $attackCmd = $task->getAttackCmd();
    $this->assertStringContainsString("--hex-salt", $attackCmd);
    $this->assertStringContainsString("#HL# -a3 ?l?l?l?l", $attackCmd);
  }

  /**
   * Test that task creation does not prepend --hex-salt a second time when
   * the attack command already contains it.
   *
   * @return void
   * @throws Exception
   */
  public function testCreateTaskDoesNotDuplicateHexSalt(): void {
    $fixtures = $this->createTaskFixtures();
    Factory::getHashlistFactory()->set($fixtures["hashlist"], Hashlist::HEX_SALT, 1);

    $task = TaskUtils::createTask(
      $fixtures["hashlist"]->getId(),
      "Test",
      "--hex-salt #HL# -a3 ?l?l?l?l",
      600,
      30,
      'speed',
      '',
      false,
      false,
      0,
      '',
      0,
      0,
      0,
      [],
      $fixtures["crackerBinary"]->getId(),
      $fixtures["user"]
    );
    $taskWrapper = Factory::getTaskWrapperFactory()->get($task->getTaskWrapperId());
    $this->assertNotNull($taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskWrapperFactory(), $taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskFactory(), $task);

    $attackCmd = $task->getAttackCmd();
    $this->assertStringContainsString("--hex-salt", $attackCmd);
    $this->assertSame(1, substr_count($attackCmd, "--hex-salt"));
  }

  /**
   * Test that task creation leaves the attack command unchanged when the
   * hashlist does not have the hex salt option enabled.
   *
   * @return void
   * @throws Exception
   */
  public function testCreateTaskDoesNotPrependHexSaltWithoutFlag(): void {
    $fixtures = $this->createTaskFixtures();

    $task = TaskUtils::createTask(
      $fixtures["hashlist"]->getId(),
      "Test",
      "#HL# -a3 ?l?l?l?l",
      600,
      30,
      'speed',
      '',
      false,
      false,
      0,
      '',
      0,
      0,
      0,
      [],
      $fixtures["crackerBinary"]->getId(),
      $fixtures["user"]
    );
    $taskWrapper = Factory::getTaskWrapperFactory()->get($task->getTaskWrapperId());
    $this->assertNotNull($taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskWrapperFactory(), $taskWrapper);
    $this->registerDatabaseObject(Factory::getTaskFactory(), $task);

    $this->assertStringNotContainsString("--hex-salt", $task->getAttackCmd());
    $this->assertStringContainsString("#HL# -a3 ?l?l?l?l", $task->getAttackCmd());
  }

  /**
   * Creates a supertask wrapper with the given maxAgents containing a high and a low priority
   * subtask without own limits, plus three agents which have access to it.
   *
   * @throws Exception
   */
  private function createSupertaskFixtures(int $wrapperMaxAgents): array {
    $accessGroup = $this->createAccessGroup("phpunitSupertask");
    $hashlist = $this->createHashlist($accessGroup, $this->createHashType());
    $taskWrapper = $this->createTaskWrapper($accessGroup, $hashlist, DTaskTypes::SUPERTASK);
    $taskWrapper = Factory::getTaskWrapperFactory()->mset($taskWrapper, [TaskWrapper::MAX_AGENTS => $wrapperMaxAgents]);
    $crackerBinaryType = $this->createCrackerBinaryType();
    $crackerBinary = $this->createCrackerBinary($crackerBinaryType, $accessGroup->getId());

    $high = $this->createTask($taskWrapper, $crackerBinary, $crackerBinaryType);
    $high = Factory::getTaskFactory()->mset($high, [Task::PRIORITY => 10, Task::MAX_AGENTS => 0]);
    $low = $this->createTask($taskWrapper, $crackerBinary, $crackerBinaryType);
    $low = Factory::getTaskFactory()->mset($low, [Task::PRIORITY => 5, Task::MAX_AGENTS => 0]);

    $agents = [];
    foreach (["a", "b", "c"] as $name) {
      $agent = $this->createAgent("phpunitSupertask_" . $name);
      $this->createDatabaseObject(Factory::getAccessGroupAgentFactory(), new AccessGroupAgent(null, $accessGroup->getId(), $agent->getId()));
      $agents[$name] = $agent;
    }
    return ["taskWrapper" => $taskWrapper, "high" => $high, "low" => $low, "agents" => $agents];
  }

  /**
   * @throws Exception
   */
  private function assign(Task $task, Agent $agent): void {
    $this->createDatabaseObject(Factory::getAssignmentFactory(), new Assignment(null, $task->getId(), $agent->getId(), '0'));
  }

  /**
   * @return int[] ids of the tasks of the given wrapper the agent would get offered
   * @throws Exception
   */
  private function candidateTaskIds(Agent $agent, TaskWrapper $taskWrapper): array {
    $tasks = array_filter(TaskUtils::getBestTask($agent, true), fn(Task $t) => $t->getTaskWrapperId() == $taskWrapper->getId());
    return array_values(array_map(fn(Task $t) => $t->getId(), $tasks));
  }

  /**
   * The supertask limit counts agents on all subtasks of the wrapper, not only on the task itself.
   *
   * @return void
   * @throws Exception
   */
  public function testIsSaturatedByOtherAgentsRespectsSupertaskLimit(): void {
    $f = $this->createSupertaskFixtures(2);
    $this->assign($f["low"], $f["agents"]["a"]);

    // one of two slots used: nobody is saturated yet
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["b"]));
    $this->assertFalse(TaskUtils::isWrapperSaturatedByOtherAgents($f["taskWrapper"], $f["agents"]["b"]));

    $this->assign($f["high"], $f["agents"]["b"]);

    // both slots used by a and b: a third agent is rejected on either subtask ...
    $this->assertTrue(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["c"]));
    $this->assertTrue(TaskUtils::isSaturatedByOtherAgents($f["low"], $f["agents"]["c"]));
    // ... while the assigned agents do not count themselves
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["b"]));
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["low"], $f["agents"]["a"]));
  }

  /**
   * An agent which is already running on a supertask is released when the supertask limit is lowered.
   *
   * @return void
   * @throws Exception
   */
  public function testIsSaturatedByOtherAgentsReleasesRunningAgentWhenSupertaskLimitLowered(): void {
    $f = $this->createSupertaskFixtures(2);
    $this->assign($f["low"], $f["agents"]["a"]);
    $this->assign($f["high"], $f["agents"]["b"]);
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["b"]));

    Factory::getTaskWrapperFactory()->mset($f["taskWrapper"], [TaskWrapper::MAX_AGENTS => 1]);

    $this->assertTrue(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["b"]));
  }

  /**
   * A supertask limit of 0 means unlimited.
   *
   * @return void
   * @throws Exception
   */
  public function testIsSaturatedByOtherAgentsSupertaskWithoutLimit(): void {
    $f = $this->createSupertaskFixtures(0);
    $this->assign($f["low"], $f["agents"]["a"]);
    $this->assign($f["high"], $f["agents"]["b"]);

    $this->assertFalse(TaskUtils::isWrapperSaturatedByOtherAgents($f["taskWrapper"], $f["agents"]["c"]));
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["c"]));
  }

  /**
   * The task's own maxAgents is still enforced next to the supertask limit.
   *
   * @return void
   * @throws Exception
   */
  public function testIsSaturatedByOtherAgentsStillRespectsTaskLimit(): void {
    $f = $this->createSupertaskFixtures(0);
    $f["high"] = Factory::getTaskFactory()->mset($f["high"], [Task::MAX_AGENTS => 1]);
    $this->assign($f["high"], $f["agents"]["a"]);

    $this->assertTrue(TaskUtils::isSaturatedByOtherAgents($f["high"], $f["agents"]["b"]));
    $this->assertFalse(TaskUtils::isSaturatedByOtherAgents($f["low"], $f["agents"]["b"]));
  }

  /**
   * When the supertask limit is reached by an agent on a low priority subtask, the higher priority
   * subtask must not be offered to another agent either.
   *
   * @return void
   * @throws Exception
   */
  public function testGetBestTaskRespectsSupertaskLimitAcrossSubtasks(): void {
    $f = $this->createSupertaskFixtures(1);

    $this->assertEquals([$f["high"]->getId(), $f["low"]->getId()], $this->candidateTaskIds($f["agents"]["b"], $f["taskWrapper"]));

    $this->assign($f["low"], $f["agents"]["a"]);

    $this->assertEquals([], $this->candidateTaskIds($f["agents"]["b"], $f["taskWrapper"]));
    // the agent occupying the slot still gets the supertask offered
    $this->assertEquals([$f["high"]->getId(), $f["low"]->getId()], $this->candidateTaskIds($f["agents"]["a"], $f["taskWrapper"]));
  }

  public function testNormalizeColorKeepsSixHexDigitsWithoutHash(): void {
    $this->assertSame('7C6EFF', TaskUtils::normalizeColor('7C6EFF'));
    $this->assertSame('a1b2c3', TaskUtils::normalizeColor('#a1b2c3'));
    $this->assertSame('a1b2c3', TaskUtils::normalizeColor(' #a1b2c3 '));
  }

  public function testNormalizeColorTakesNullOrAnEmptyStringAsNoColor(): void {
    $this->assertNull(TaskUtils::normalizeColor(null));
    $this->assertNull(TaskUtils::normalizeColor(''));
    $this->assertNull(TaskUtils::normalizeColor('  '));
  }

  #[DataProvider('invalidColorProvider')]
  public function testNormalizeColorRefusesAnythingElse(string $color): void {
    $this->expectException(HttpError::class);

    TaskUtils::normalizeColor($color);
  }

  /**
   * The old UI shows exception messages without escaping them, so the message must not repeat the value.
   */
  public function testNormalizeColorLeavesTheValueOutOfItsMessage(): void {
    $color = '<img src=x onerror=alert(1)>';

    try {
      TaskUtils::normalizeColor($color);
      $this->fail('an invalid color has to be refused');
    }
    catch (HttpError $e) {
      $this->assertStringNotContainsString($color, $e->getMessage());
    }
  }

  public static function invalidColorProvider(): array {
    return [
      'too short' => ['abc'],
      'not hex' => ['ghijkl'],
      // the old check only looked for six letters or digits anywhere in the value
      'six letters inside other text' => ['blue, my favourite'],
      'too long' => ['#a1b2c3d4'],
    ];
  }
}
