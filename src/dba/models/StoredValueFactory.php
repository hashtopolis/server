<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<StoredValue>
 */
class StoredValueFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "StoredValue";
  }

  public function getModelTable(): string {
    return "StoredValue";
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
   * @return StoredValue
   */
  public function getNullObject(): StoredValue {
    return new StoredValue(-1, null);
  }

  /**
   * @param array $dict
   * @return StoredValue
   */
  public function createObjectFromDict(array $dict): StoredValue {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new StoredValue($dict['storedvalueid'], $dict['val']);
  }
}
