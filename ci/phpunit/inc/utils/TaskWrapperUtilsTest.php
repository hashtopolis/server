<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\CrackerBinaryHashtype;
use Hashtopolis\dba\models\HashType;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\inc\Util;
use Hashtopolis\inc\defines\DDirectories;
use Hashtopolis\inc\apiv2\error\HttpConflict;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;
use Override;
use PDOException;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for TaskWrapperUtils.
 * setUp creates fixtures for the tests.
 * TestBase::tearDown() cleans them up in reverse registration order.
 */
final class TaskWrapperUtilsTest extends TestBase {
  private ?AbstractModel $type = null;
  private ?AbstractModel $binary = null;
  private string|false $savedBackendUrl = false;

  // Creates a CrackerBinaryType and one CrackerBinary before each test.
  // These records provide valid IDs for the "happy path" tests and a known
  // duplicate name for the conflict test.
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
    $this->type = $this->createDatabaseObject(
      Factory::getCrackerBinaryTypeFactory(),
      new CrackerBinaryType(null, 'test-crackerutils-type', 1)
    );
    $this->binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://example.com', 'testcracker', null, 1)
    );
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
    $group = $this->createAccessGroup('test-wrapper-group');
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($group, $hashType);
    $taskWrapper = $this->createTaskWrapper($group, $hashlist);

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
    $user = $this->createUser('test-user');
    $group = $this->createAccessGroup('test-group');
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($group, $hashType);
    $taskWrapper = $this->createTaskWrapper($group, $hashlist);

    $crackerBinaryType = $this->createCrackerBinaryType();
    $crackerBinary = $this->createCrackerBinary($crackerBinaryType);
    $task = $this->createTask($taskWrapper, $crackerBinary, $crackerBinaryType);

    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group->getId(), $user->getId()));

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
    $user = $this->createUser('test-user');
    $group = $this->createAccessGroup('test-group');
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($group, $hashType);
    $taskWrapper = $this->createTaskWrapper($group, $hashlist);

    $this->expectException(HttpError::class);
    $this->expectExceptionMessage('Invalid task, Taskwrapper does not have a task');
    TaskWrapperUtils::updatePriority($taskWrapper->getId(), 10, $user);
  }

  /*
   * Verifies that updatePriority() correctly handles a supertask wrapper.
   */
  public function testUpdatePrioritySupertaskSuccess(): void {
    $user = $this->createUser('test-user');
    $group = $this->createAccessGroup('test-group');
    $hashType = $this->createHashType();
    $hashlist = $this->createHashlist($group, $hashType);
    $taskWrapper = $this->createTaskWrapper($group, $hashlist, \Hashtopolis\inc\defines\DTaskTypes::SUPERTASK);

    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group->getId(), $user->getId()));

    TaskWrapperUtils::updatePriority($taskWrapper->getId(), 10, $user);
    $this->assertTrue(true);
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
}
