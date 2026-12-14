<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Zap>
 */
class ZapFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Zap";
  }

  public function getModelTable(): string {
    return "Zap";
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
   * @return Zap
   */
  public function getNullObject(): Zap {
    return new Zap(-1, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Zap
   */
  public function createObjectFromDict(array $dict): Zap {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Zap($dict['zapid'], $dict['hash'], $dict['solvetime'], $dict['agentid'], $dict['hashlistid']);
  }
}
