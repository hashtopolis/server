<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\inc\defines\DTaskTypes;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;
use Override;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for TaskWrapperUtils.
 * setUp creates fixtures for the tests.
 * TestBase::tearDown() cleans them up in reverse registration order.
 */
final class TaskWrapperUtilsTest extends TestBase {
  private string|false $savedBackendUrl = false;

  // Creates a CrackerBinaryType and one CrackerBinary before each test.
  // These records provide valid IDs for the "happy path" tests and a known
  // duplicate name for the conflict test.
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
  }

  #[Override]
  protected function tearDown(): void {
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

  /*
   * Verifies that getTaskWrapper() returns the correct TaskWrapper when the ID
   * matches a record in the database.
   */
  public function testGetTaskWrapperValidIdReturnsTaskWrapper(): void {
    $taskWrapperHelper = $this->createTaskWrapperHelper(true, DTaskTypes::NORMAL);
    $taskWrapper = $taskWrapperHelper['taskWrapper'];

    $result = TaskWrapperUtils::getTaskWrapper($taskWrapper->getId());
    $this->assertSame($taskWrapper->getId(), $result->getId());
  }

  /*
   * Verifies that getTaskWrapper() throws HTException when the ID does not match
   * any row — the caller must handle the "invalid taskwrapper" case.
   */
  public function testGetTaskWrapperInvalidIdThrowsHTException(): void {
    $this->expectException(HTException::class);
    $this->expectExceptionMessage('Invalid taskwrapper!');
    TaskWrapperUtils::getTaskWrapper(99999);
  }

  /*
   * Verifies that updatePriority() correctly updates the priority of a normal task
   * associated with the task wrapper.
   */
  public function testUpdatePriorityNormalTaskSuccess(): void {
    $taskHelper = $this->createTaskHelper();
    $user = $taskHelper['user'];
    $taskWrapper = $taskHelper['taskWrapper'];
    $task = $taskHelper['task'];

    $newPriority = 10;
    TaskWrapperUtils::updatePriority($taskWrapper->getId(), $newPriority, $user);

    $reloadedTask = Factory::getTaskFactory()->get($task->getId());
    $this->assertEquals($newPriority, $reloadedTask->getPriority());
  }

  /*
   * Verifies that updatePriority() throws HttpError when the task wrapper is of
   * type NORMAL but no associated task is found.
   */
  public function testUpdatePriorityNormalTaskNoTaskThrowsHttpError(): void {
    $taskWrapperHelper = $this->createTaskWrapperHelper(true, DTaskTypes::NORMAL);
    $user = $taskWrapperHelper['user'];
    $taskWrapper = $taskWrapperHelper['taskWrapper'];

    $this->expectException(HttpError::class);
    $this->expectExceptionMessage('Invalid task, Taskwrapper does not have a task');
    $priority = 10;
    TaskWrapperUtils::updatePriority($taskWrapper->getId(), $priority, $user);
    $reloadedTaskWrapper = Factory::getTaskWrapperFactory()->get($taskWrapper->getId());
    $this->assertEquals($priority, $reloadedTaskWrapper->getPriority());
  }

  /*
   * Verifies that updatePriority() correctly handles a supertask wrapper.
   */
  public function testUpdatePrioritySupertaskSuccess(): void {
    $taskWrapperHelper = $this->createTaskWrapperHelper(true, DTaskTypes::SUPERTASK);
    $user = $taskWrapperHelper['user'];
    $group =  $taskWrapperHelper['accessGroup'];
    $taskWrapper = $taskWrapperHelper['taskWrapper'];

    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group->getId(), $user->getId()));

    TaskWrapperUtils::updatePriority($taskWrapper->getId(), 10, $user);
  }

  /*
   * Verifies that updatePriority() throws HTException when the task wrapper ID
   * is invalid.
   */
  public function testUpdatePriorityInvalidIdThrowsHTException(): void {
    $user = $this->createUser('test-user');
    $this->expectException(HTException::class);
    TaskWrapperUtils::updatePriority(99999, 10, $user);
  }

  /*
   * Verifies that updatePriority() throws HttpError when the task wrapper type
   * is not recognized.
   */
  public function testUpdatePriorityUnrecognizedTaskTypeThrowsHttpError(): void {
    $taskWrapperHelper = $this->createTaskWrapperHelper(true, 999);
    $user = $taskWrapperHelper['user'];
    $taskWrapper = $taskWrapperHelper['taskWrapper'];

    $this->expectException(HttpError::class);
    $this->expectExceptionMessage('Internal Error: taskType not recognized');
    TaskWrapperUtils::updatePriority($taskWrapper->getId(), 10, $user);
  }
}
