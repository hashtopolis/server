<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AccessGroupUser>
 */
class AccessGroupUserFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AccessGroupUser";
  }

  public function getModelTable(): string {
    return "AccessGroupUser";
  }

  public function isMapping(): bool {
    return false;
  }

  public function isCachable(): bool {
    return false;
  }

  public function getCacheValidTime(): int {
    return -1;
  }

  /**
   * @return AccessGroupUser
   */
  public function getNullObject(): AccessGroupUser {
    return new AccessGroupUser(-1, null, null);
  }

  /**
   * @param array $dict
   * @return AccessGroupUser
   */
  public function createObjectFromDict(array $dict): AccessGroupUser {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AccessGroupUser($dict['accessgroupuserid'], $dict['accessgroupid'], $dict['userid']);
  }
}
