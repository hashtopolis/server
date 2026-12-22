<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\ApiGroup;
use Hashtopolis\dba\models\ApiKey;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\inc\defines\USection;
use Hashtopolis\inc\defines\USectionTest;
use Hashtopolis\inc\defines\USectionUser;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for ApiUtils.
 */
final class ApiUtilsTest extends TestBase {
  /*
   * Verifies that update() correctly updates permissions for a valid API group
   * and does not affect other permissions.
   */
  public function testUpdateSuccess(): void {
    $initialPerms = [
      USection::TEST => [
        USectionTest::CONNECTION => false,
        USectionTest::ACCESS => true,
      ],
      USection::USER => [
        USectionUser::ENABLE_USER => true,
      ]
    ];
    $group = $this->createApiGroup(json_encode($initialPerms));

    // update connection permission
    ApiUtils::update($group->getId(), [USectionTest::CONNECTION . "-1"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $perms = json_decode($reloaded->getPermissions(), true);

    $this->assertTrue($perms[USection::TEST][USectionTest::CONNECTION]);
    // following assertions should be unchanged
    $this->assertTrue($perms[USection::TEST][USectionTest::ACCESS]);
    $this->assertTrue($perms[USection::USER][USectionUser::ENABLE_USER]);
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
    $group = $this->createApiGroup('ALL');

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Administrator group cannot be changed!");
    ApiUtils::update($group->getId(), [USectionTest::CONNECTION . "-1"], USection::TEST);
  }

  /*
   * Verifies that update() ignores permission strings with an invalid format.
   */
  public function testUpdateInvalidFormat(): void {
    $group = $this->createApiGroup(json_encode([USection::TEST => [USectionTest::CONNECTION => false]]));
    $initialPerms = $group->getPermissions();

    ApiUtils::update($group->getId(), ["invalid-format"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $this->assertSame($initialPerms, $reloaded->getPermissions());
  }

  /*
   * Verifies that update() ignores constants that are not part of the specified section.
   */
  public function testUpdateConstantNotInSection(): void {
    $group = $this->createApiGroup(json_encode([USection::TEST => [USectionTest::CONNECTION => false]]));
    $initialPerms = $group->getPermissions();

    // Use a constant that doesn't exist in USectionTest
    ApiUtils::update($group->getId(), ["NON_EXISTENT-1"], USection::TEST);

    $reloaded = Factory::getApiGroupFactory()->get($group->getId());
    $this->assertSame($initialPerms, $reloaded->getPermissions());
  }

  /*
   * Verifies that editKey() successfully updates the user, group, and validity dates of an API key.
   */
  public function testEditKeySuccess(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');
    $newGroup = $this->createApiGroup('new-group');
    $key = $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-access-key', 0, $user->getId(), $group->getId()));

    $startValid = '2026-01-01 00:00:00';
    $endValid = '2026-12-31 23:59:59';

    ApiUtils::editKey($key->getId(), $user->getId(), $newGroup->getId(), $startValid, $endValid);

    $reloaded = Factory::getApiKeyFactory()->get($key->getId());
    $this->assertSame($user->getId(), $reloaded->getUserId());
    $this->assertSame($newGroup->getId(), $reloaded->getApiGroupId());
    $this->assertSame(strtotime($startValid), $reloaded->getStartValid());
    $this->assertSame(strtotime($endValid), $reloaded->getEndValid());
  }

  /*
   * Verifies that editKey() throws an exception when the API key ID is invalid.
   */
  public function testEditKeyInvalidKeyId(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid API key!");
    ApiUtils::editKey(9999, $user->getId(), $group->getId(), '2026-01-01', '2026-12-31');
  }

  /*
   * Verifies that editKey() throws an exception when the user ID is invalid.
   */
  public function testEditKeyInvalidUserId(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');
    $key = $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-access-key', 0, $user->getId(), $group->getId()));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid user selected!");
    ApiUtils::editKey($key->getId(), 9999, $group->getId(), '2026-01-01', '2026-12-31');
  }

  /*
   * Verifies that editKey() throws an exception when the API group ID is invalid.
   */
  public function testEditKeyInvalidGroupId(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');
    $key = $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-access-key', 0, $user->getId(), $group->getId()));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid API group selected!");
    ApiUtils::editKey($key->getId(), $user->getId(), 9999, '2026-01-01', '2026-12-31');
  }

  /*
   * Verifies that editKey() throws an exception when the provided user ID does not match the key owner.
   */
  public function testEditKeyOwnershipMismatch(): void {
    $user1 = $this->createUser('user-1');
    $user2 = $this->createUser('user-2');
    $group = $this->createApiGroup('test-group');

    $key = $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-access-key', 0, $user1->getId(), $group->getId()));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Can't change key owner!");
    ApiUtils::editKey($key->getId(), $user2->getId(), $group->getId(), '2026-01-01', '2026-12-31');
  }

  /*
   * Verifies that createKey() successfully creates a new API key for a valid user and group.
   */
  public function testCreateKeySuccess(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');

    ApiUtils::createKey($user->getId(), $group->getId());

    // Verify that a key was actually created
    $qF = new QueryFilter(ApiKey::USER_ID, $user->getId(), "=");
    $keys = Factory::getApiKeyFactory()->filter([Factory::FILTER => $qF]);

    $this->assertNotEmpty($keys);
    $this->registerDatabaseObjects(Factory::getApiKeyFactory(), $keys);
    $key = current($keys);
    $this->assertSame($user->getId(), $key->getUserId());
    $this->assertSame($group->getId(), $key->getApiGroupId());
    $this->assertSame(30, strlen($key->getAccessKey()));
  }

  /*
   * Verifies that createKey() throws an exception when an invalid user ID is provided.
   */
  public function testCreateKeyInvalidUserId(): void {
    $group = $this->createApiGroup('test-group');

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid user ID!");
    ApiUtils::createKey(9999, $group->getId());
  }

  /*
   * Verifies that createKey() throws an exception when an invalid group ID is provided.
   */
  public function testCreateKeyInvalidGroupId(): void {
    $user = $this->createUser('test-user');

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid API group ID!");
    ApiUtils::createKey($user->getId(), 9999);
  }

  /*
   * Verifies that deleteKey() successfully deletes an existing API key.
   */
  public function testDeleteKeySuccess(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup('test-group');
    $key = $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-access-key', 0, $user->getId(), $group->getId()));
    $keyId = $key->getId();

    ApiUtils::deleteKey($keyId);

    $reloaded = Factory::getApiKeyFactory()->get($keyId);
    $this->assertNull($reloaded);
  }

  /*
   * Verifies that deleteKey() throws an exception when an invalid key ID is provided.
   */
  public function testDeleteKeyInvalidId(): void {
    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid API key ID!");
    ApiUtils::deleteKey(9999);
  }

  /*
   * Verifies that createGroup() successfully creates a new API group with default permissions.
   */
  public function testCreateGroupSuccess(): void {
    $name = 'test-group-' . uniqid('', true);
    ApiUtils::createGroup($name);

    $qF = new QueryFilter(ApiGroup::NAME, $name, "=");
    $groups = Factory::getApiGroupFactory()->filter([Factory::FILTER => $qF]);

    $this->assertNotEmpty($groups);
    $group = current($groups);
    $this->registerDatabaseObject(Factory::getApiGroupFactory(), $group);

    $this->assertSame($name, $group->getName());
    $this->assertSame('{}', $group->getPermissions());
  }

  /*
   * Verifies that createGroup() correctly encodes special characters in the group name.
   */
  public function testCreateGroupHtmlEncoding(): void {
    $name = 'test <group> & "quotes"';
    $expectedName = htmlentities($name, ENT_QUOTES, "UTF-8");

    ApiUtils::createGroup($name);

    $qF = new QueryFilter(ApiGroup::NAME, $expectedName, "=");
    $groups = Factory::getApiGroupFactory()->filter([Factory::FILTER => $qF]);

    $this->assertNotEmpty($groups);
    $group = current($groups);
    $this->registerDatabaseObject(Factory::getApiGroupFactory(), $group);
    $this->assertSame($expectedName, $group->getName());
  }

  /*
   * Verifies that deleteGroup() successfully deletes an existing API group.
   */
  public function testDeleteGroupSuccess(): void {
    $group = $this->createApiGroup();
    $groupId = $group->getId();

    ApiUtils::deleteGroup($groupId);

    $reloaded = Factory::getApiGroupFactory()->get($groupId);
    $this->assertNull($reloaded);
  }

  /*
   * Verifies that deleteGroup() throws an exception when an invalid group ID is provided.
   */
  public function testDeleteGroupInvalidId(): void {
    $this->expectException(HTException::class);
    $this->expectExceptionMessage("Invalid group ID!");
    ApiUtils::deleteGroup(9999);
  }

  /*
   * Verifies that deleteGroup() throws an exception when the group has associated API keys.
   */
  public function testDeleteGroupWithMembers(): void {
    $user = $this->createUser('test-user');
    $group = $this->createApiGroup();
    $this->createDatabaseObject(Factory::getApiKeyFactory(), new ApiKey(null, time(), time() + 3600, 'test-key', 0, $user->getId(), $group->getId()));

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("You cannot delete an API group with members!");
    ApiUtils::deleteGroup($group->getId());
  }
}
