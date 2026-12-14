<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<RightGroup>
 */
class RightGroupFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "RightGroup";
  }

  public function getModelTable(): string {
    return "RightGroup";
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
   * @return RightGroup
   */
  public function getNullObject(): RightGroup {
    return new RightGroup(-1, null, null);
  }

  /**
   * @param array $dict
   * @return RightGroup
   */
  public function createObjectFromDict(array $dict): RightGroup {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new RightGroup($dict['rightgroupid'], $dict['groupname'], $dict['permissions']);
  }
}
