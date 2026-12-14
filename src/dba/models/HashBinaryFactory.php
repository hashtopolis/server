<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<HashBinary>
 */
class HashBinaryFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "HashBinary";
  }

  public function getModelTable(): string {
    return "HashBinary";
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
   * @return HashBinary
   */
  public function getNullObject(): HashBinary {
    return new HashBinary(-1, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return HashBinary
   */
  public function createObjectFromDict(array $dict): HashBinary {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new HashBinary($dict['hashbinaryid'], $dict['hashlistid'], $dict['essid'], $dict['hash'], $dict['plaintext'], $dict['timecracked'], $dict['chunkid'], $dict['iscracked'], $dict['crackpos']);
  }
}
