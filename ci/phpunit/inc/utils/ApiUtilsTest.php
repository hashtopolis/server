<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\ApiGroup;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\defines\USection;
use Hashtopolis\inc\defines\USectionTest;
use Hashtopolis\TestBase;
use Override;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for ApiUtils.
 */
final class ApiUtilsTest extends TestBase {
  private string|false $savedBackendUrl = false;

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
   * Verifies that update() correctly updates permissions for a valid API group.
   */
  public function testUpdateSuccess(): void {
    $group = $this->createDatabaseObject(Factory::getApiGroupFactory(), new ApiGroup(null, json_encode([USection::TEST => [USectionTest::CONNECTION => false]]), 'test-group'));

    ApiUtils::update($group->getId(), [USectionTest::CONNECTION . "-1"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $perms = json_decode($reloaded->getPermissions(), true);

    $this->assertTrue($perms[USection::TEST][USectionTest::CONNECTION]);
  }

  /*
   * Verifies that update() throws an exception when an invalid group ID is provided.
   */
  public function testUpdateInvalidGroup(): void {
    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid API group!");
    ApiUtils::update(9999, [], USection::TEST);
  }

  /*
   * Verifies that update() throws an exception when attempting to modify an administrator group.
   */
  public function testUpdateAdminGroup(): void {
    $group = $this->createDatabaseObject(Factory::getApiGroupFactory(), new ApiGroup(null, 'ALL', 'admin-group'));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Administrator group cannot be changed!");
    ApiUtils::update($group->getId(), [USectionTest::CONNECTION . "-1"], USection::TEST);
  }

  /*
   * Verifies that update() ignores permission strings with an invalid format.
   */
  public function testUpdateInvalidFormat(): void {
    $group = $this->createDatabaseObject(Factory::getApiGroupFactory(), new ApiGroup(null, json_encode([USection::TEST => [USectionTest::CONNECTION => false]]), 'test-group'));
    $initialPerms = $group->getPermissions();

    ApiUtils::update($group->getId(), ["invalid-format"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $this->assertEquals($initialPerms, $reloaded->getPermissions());
  }

  /*
   * Verifies that update() ignores constants that are not part of the specified section.
   */
  public function testUpdateConstantNotInSection(): void {
    $group = $this->createDatabaseObject(Factory::getApiGroupFactory(), new ApiGroup(null, json_encode([USection::TEST => [USectionTest::CONNECTION => false]]), 'test-group'));
    $initialPerms = $group->getPermissions();

    // Use a constant that doesn't exist in USectionTest
    ApiUtils::update($group->getId(), ["NON_EXISTENT-1"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $this->assertEquals($initialPerms, $reloaded->getPermissions());
  }
}
