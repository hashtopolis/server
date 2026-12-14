<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<HashType>
 */
class HashTypeFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "HashType";
  }

  public function getModelTable(): string {
    return "HashType";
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
   * @return HashType
   */
  public function getNullObject(): HashType {
    return new HashType(-1, null, null, null);
  }

  /**
   * @param array $dict
   * @return HashType
   */
  public function createObjectFromDict(array $dict): HashType {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new HashType($dict['hashtypeid'], $dict['description'], $dict['issalted'], $dict['isslowhash']);
  }
}
