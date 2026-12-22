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
    $username1 = $this->uniqueUsername('user1');

    // Create users using the factory to avoid the side effects of UserUtils::createUser (like mailing)
    $user1 = new User(null, $username1, $username1 . '@example.com', 'hash', 'salt', 1, 1, 0, time(), 3600, 1);

    Factory::getUserFactory()->save($user1);

    $this->registerDatabaseObject(Factory::getUserFactory(), $user1);

    $usersDatabase = UserUtils::getUsers();

    $this->assertIsArray($usersDatabase);
    $this->assertGreaterThanOrEqual(1, count($usersDatabase));

    // Verify our created users are in the list
    $foundUser = false;
    foreach ($usersDatabase as $u) {
      if ($u->getId() === $user1->getId()) {
        $foundUser = true;
        break;
      }
    }

    $this->assertTrue($foundUser, "User 1 should be present in the user list");
  }
}
