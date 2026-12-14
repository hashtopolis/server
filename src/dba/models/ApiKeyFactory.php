<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<ApiKey>
 */
class ApiKeyFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "ApiKey";
  }

  public function getModelTable(): string {
    return "ApiKey";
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
   * @return ApiKey
   */
  public function getNullObject(): ApiKey {
    return new ApiKey(-1, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return ApiKey
   */
  public function createObjectFromDict(array $dict): ApiKey {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new ApiKey($dict['apikeyid'], $dict['startvalid'], $dict['endvalid'], $dict['accesskey'], $dict['accesscount'], $dict['userid'], $dict['apigroupid']);
  }
}
