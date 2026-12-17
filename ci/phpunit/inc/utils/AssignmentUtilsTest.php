<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\Assignment;
use Hashtopolis\dba\models\User;
use Hashtopolis\dba\models\Agent;
use Hashtopolis\dba\models\AccessGroup;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\dba\models\AccessGroupAgent;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;
use Override;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for AssignmentUtils.
 * setUp creates a User to use as fixtures.
 * TestBase::tearDown() cleans them up in reverse registration order (binary before type).
 */
final class AssignmentUtilsTest extends TestBase {
  private ?User $user;
  private string|false $savedBackendUrl = false;

  // Creates a User before each test.
  // These records provide valid IDs for the "happy path" tests and a known
  // duplicate name for the conflict test.
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
    $this->user = $this->createUser('test-user');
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
   * Verifies that setBenchmark() correctly updates the benchmark of an existing assignment.
   */
  public function testSetBenchmarkSuccess(): void {
    $helper = $this->createTaskHelper();
    $agent = $this->createAgent('test-agent');
    $task = $helper['task'];

    $assignment = $this->createDatabaseObject(Factory::getAssignmentFactory(), new Assignment(null, $task->getId(), $agent->getId(), '1.0', 'initial-benchmark'));

    $group = $this->createAccessGroup('test-group');
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group->getId(), $this->user->getId()));
    $this->createDatabaseObject(Factory::getAccessGroupAgentFactory(), new AccessGroupAgent(null, $group->getId(), $agent->getId()));

    AssignmentUtils::setBenchmark($assignment->getId(), 'new-benchmark', $this->user);

    $reloaded = Factory::getAssignmentFactory()->get($assignment->getId());
    $this->assertEquals('new-benchmark', $reloaded->getBenchmark());
  }

  /*
   * Verifies that setBenchmark() throws HTException when the assignment ID does not match
   * any row — the caller must handle the "assignment not found" case.
   */
  public function testSetBenchmarkInvalidAssignmentThrowsHTException(): void {
    $user = $this->createDatabaseObject(Factory::getUserFactory(), new User(null, 'test-user', 'email', 'hash', 'salt', 1, 0, 0, 0, 0, 1));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage('No assignment found with this id to change benchmark of');
    AssignmentUtils::setBenchmark(999999, 'benchmark', $user);
  }

  /*
   * Verifies that setBenchmark() throws HTException when the user does not have access
   * to the agent associated with the assignment.
   */
  public function testSetBenchmarkNoAccessThrowsHTException(): void {
    $helper = $this->createTaskHelper();
    $agent = $this->createAgent('test-agent');
    $task = $helper['task'];

    $assignment = $this->createDatabaseObject(Factory::getAssignmentFactory(), new Assignment(null, $task->getId(), $agent->getId(), '1.0', 'initial-benchmark'));
    $groupUsersA = $this->createAccessGroup('group-users-a');
    $groupUsersB = $this->createAccessGroup('group-users-b');

    $this->createDatabaseObject(Factory::getAccessGroupAgentFactory(), new AccessGroupAgent(null, $groupUsersA->getId(), $agent->getId()));
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $groupUsersB->getId(), $this->user->getId()));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage('No access to this agent!');
    AssignmentUtils::setBenchmark($assignment->getId(), 'benchmark', $this->user);
  }
}
