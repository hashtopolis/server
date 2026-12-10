<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Speed>
 */
class SpeedFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Speed";
  }

  public function getModelTable(): string {
    return "Speed";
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
   * @return Speed
   */
  public function getNullObject(): Speed {
    return new Speed(-1, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Speed
   */
  public function createObjectFromDict(array $dict): Speed {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Speed($dict['speedid'], $dict['agentid'], $dict['taskid'], $dict['speed'], $dict['time']);
  }
}
