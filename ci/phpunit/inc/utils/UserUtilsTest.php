<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\User;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\inc\apiv2\error\HttpConflict;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\InternalError;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;

require_once(dirname(__FILE__) . '/../../TestBase.php');

final class UserUtilsTest extends TestBase {
  protected function setUp(): void {
    parent::setUp();

    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $_SERVER['SERVER_PORT'] = $_SERVER['SERVER_PORT'] ?? 80;
    \hashtopolis_clear_test_mocks();
  }

  /**
   * @throws InternalError
   * @throws HTException
   * @throws HttpError
   * @throws HttpConflict
   */
  public function testCreateUserDoesNotCallSendMailWhenMailIsNotConfigured(): void {
    $mailCallCount = 0;
    $username = $this->uniqueUsername('mail_disabled');

    \hashtopolis_set_test_mock('Hashtopolis\\inc\\is_file', static function ($path): bool {
      return false;
    });
    \hashtopolis_set_test_mock('Hashtopolis\\inc\\mail', static function () use (&$mailCallCount): bool {
      $mailCallCount++;
      return true;
    });

    $createdUser = UserUtils::createUser($username, $username . '@example.com', $this->createRightGroup()->getId(), $this->adminUser);
    $this->registerDatabaseObject(Factory::getUserFactory(), $createdUser);

    $this->assertSame($username, $createdUser->getUsername());
    $this->assertSame(0, $mailCallCount);
  }

  /**
   * @throws InternalError
   * @throws HTException
   * @throws HttpError
   * @throws HttpConflict
   */
  public function testCreateUserCallsSendMailWhenMailIsConfigured(): void {
    $mailCalls = [];
    $username = $this->uniqueUsername('mail_enabled');

    \hashtopolis_set_test_mock('Hashtopolis\\inc\\is_file', static function ($path): bool {
      return true;
    });
    \hashtopolis_set_test_mock('Hashtopolis\\inc\\mail', static function ($to, $subject, $message, $additionalHeaders = null, $additionalParams = null) use (&$mailCalls): bool {
      $mailCalls[] = [$to, $subject, $message, $additionalHeaders, $additionalParams];
      return true;
    });

    $createdUser = UserUtils::createUser($username, $username . '@example.com', $this->createRightGroup()->getId(), $this->adminUser);
    $this->registerDatabaseObject(Factory::getUserFactory(), $createdUser);

    $this->assertCount(1, $mailCalls);
    $this->assertSame($username . '@example.com', $mailCalls[0][0]);
    $this->assertSame('Account at ' . APP_NAME, $mailCalls[0][1]);
  }

  /**
   * @throws HTException
   * @throws HttpError
   * @throws HttpConflict
   */
  public function testCreateUserThrowsWhenConfiguredSendMailFails(): void {
    $mailCallCount = 0;
    $username = $this->uniqueUsername('mail_failure');

    \hashtopolis_set_test_mock('Hashtopolis\\inc\\is_file', static function ($path): bool {
      return true;
    });
    \hashtopolis_set_test_mock('Hashtopolis\\inc\\mail', static function () use (&$mailCallCount): bool {
      $mailCallCount++;
      return false;
    });

    $this->expectException(InternalError::class);
    try {
      $createdUser = UserUtils::createUser($username, $username . '@example.com', $this->createRightGroup()->getId(), $this->adminUser);
      $this->registerDatabaseObject(Factory::getUserFactory(), $createdUser);
    }
    finally {
      $this->assertSame(1, $mailCallCount);
      $this->registerDatabaseObject(Factory::getUserFactory(), Factory::getUserFactory()->filter([Factory::FILTER => new QueryFilter(User::USERNAME, $username, "=")], true));
    }
  }

  /**
   * @throws InternalError
   * @throws HttpError
   * @throws HttpConflict
   */
  public function testCreateUserRejectsASessionLifetimeBelowTheMinimum(): void {
    $username = $this->uniqueUsername('short_lifetime');

    $this->expectException(HTException::class);
    UserUtils::createUser($username, $username . '@example.com', $this->createRightGroup()->getId(), $this->adminUser, true, RefreshTokenUtils::MIN_LIFETIME_SECONDS - 1);
  }

  private function uniqueUsername(string $prefix): string {
    return $prefix . '_' . uniqid();
  }

  /*
   * Verifies that getUsers() returns all users present in the database.
   */
  public function testGetUsers(): void {
    $newUser1 = $this->createUser('user1');
    $newUser2 = $this->createUser('user2');

    $usersDatabase = UserUtils::getUsers();

    $this->assertIsArray($usersDatabase);
    $this->assertGreaterThanOrEqual(2, count($usersDatabase));

    $this->assertContainsEquals($newUser1, $usersDatabase, "New user 1 should be present in the user list");
    $this->assertContainsEquals($newUser2, $usersDatabase, "New user 2 should be present in the user list");
  }

  /**
   * Verifies that deleteUser() throws an exception when a user tries to delete themselves.
   *
   * @throws Exception
   */
  public function testDeleteUserSelfThrowsException(): void {
    $user = $this->createUser('self-delete');

    $this->expectException(HTException::class);
    $this->expectExceptionMessage("You cannot delete yourself!");
    UserUtils::deleteUser($user->getId(), $user);
  }
}
