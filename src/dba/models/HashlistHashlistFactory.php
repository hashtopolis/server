<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<HashlistHashlist>
 */
class HashlistHashlistFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "HashlistHashlist";
  }

  public function getModelTable(): string {
    return "HashlistHashlist";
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
   * @return HashlistHashlist
   */
  public function getNullObject(): HashlistHashlist {
    return new HashlistHashlist(-1, null, null);
  }

  /**
   * @param array $dict
   * @return HashlistHashlist
   */
  public function createObjectFromDict(array $dict): HashlistHashlist {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new HashlistHashlist($dict['hashlisthashlistid'], $dict['parenthashlistid'], $dict['hashlistid']);
  }
}
