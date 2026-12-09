<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<JwtApiKey>
 */
class JwtApiKeyFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "JwtApiKey";
  }

  public function getModelTable(): string {
    return "JwtApiKey";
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
   * @return JwtApiKey
   */
  public function getNullObject(): JwtApiKey {
    return new JwtApiKey(-1, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return JwtApiKey
   */
  public function createObjectFromDict(array $dict): JwtApiKey {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new JwtApiKey($dict['jwtapikeyid'], $dict['startvalid'], $dict['endvalid'], $dict['userid'], $dict['tokenname'], $dict['isrevoked']);
  }
}
