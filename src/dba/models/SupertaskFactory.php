<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Supertask>
 */
class SupertaskFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Supertask";
  }

  public function getModelTable(): string {
    return "Supertask";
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
   * @return Supertask
   */
  public function getNullObject(): Supertask {
    return new Supertask(-1, null, null);
  }

  /**
   * @param array $dict
   * @return Supertask
   */
  public function createObjectFromDict(array $dict): Supertask {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Supertask($dict['supertaskid'], $dict['supertaskname'], $dict['crackerbinarytypeid']);
  }
}
