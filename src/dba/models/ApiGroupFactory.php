<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<ApiGroup>
 */
class ApiGroupFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "ApiGroup";
  }

  public function getModelTable(): string {
    return "ApiGroup";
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
   * @return ApiGroup
   */
  public function getNullObject(): ApiGroup {
    return new ApiGroup(-1, null, null);
  }

  /**
   * @param array $dict
   * @return ApiGroup
   */
  public function createObjectFromDict(array $dict): ApiGroup {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new ApiGroup($dict['apigroupid'], $dict['permissions'], $dict['name']);
  }
}
