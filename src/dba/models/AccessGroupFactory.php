<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AccessGroup>
 */
class AccessGroupFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AccessGroup";
  }

  public function getModelTable(): string {
    return "AccessGroup";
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
   * @return AccessGroup
   */
  public function getNullObject(): AccessGroup {
    return new AccessGroup(-1, null);
  }

  /**
   * @param array $dict
   * @return AccessGroup
   */
  public function createObjectFromDict(array $dict): AccessGroup {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AccessGroup($dict['accessgroupid'], $dict['groupname']);
  }
}
