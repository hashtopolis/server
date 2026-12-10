<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<User>
 */
class UserFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "User";
  }

  public function getModelTable(): string {
    return "User";
  }

  public function isMapping(): bool {
    return true;
  }

  public function isCachable(): bool {
    return false;
  }

  public function getCacheValidTime(): int {
    return -1;
  }

  /**
   * @return User
   */
  public function getNullObject(): User {
    return new User(-1, null, null, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return User
   */
  public function createObjectFromDict(array $dict): User {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new User($dict['userid'], $dict['username'], $dict['email'], $dict['passwordhash'], $dict['passwordsalt'], $dict['isvalid'], $dict['iscomputedpassword'], $dict['lastlogindate'], $dict['registeredsince'], $dict['sessionlifetime'], $dict['rightgroupid']);
  }
}
