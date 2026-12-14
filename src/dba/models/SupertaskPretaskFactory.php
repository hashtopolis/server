<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<SupertaskPretask>
 */
class SupertaskPretaskFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "SupertaskPretask";
  }

  public function getModelTable(): string {
    return "SupertaskPretask";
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
   * @return SupertaskPretask
   */
  public function getNullObject(): SupertaskPretask {
    return new SupertaskPretask(-1, null, null, null);
  }

  /**
   * @param array $dict
   * @return SupertaskPretask
   */
  public function createObjectFromDict(array $dict): SupertaskPretask {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new SupertaskPretask($dict['supertaskpretaskid'], $dict['supertaskid'], $dict['pretaskid'], $dict['priority']);
  }
}
