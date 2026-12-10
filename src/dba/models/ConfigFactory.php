<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Config>
 */
class ConfigFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Config";
  }

  public function getModelTable(): string {
    return "Config";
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
   * @return Config
   */
  public function getNullObject(): Config {
    return new Config(-1, null, null, null);
  }

  /**
   * @param array $dict
   * @return Config
   */
  public function createObjectFromDict(array $dict): Config {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Config($dict['configid'], $dict['configsectionid'], $dict['item'], $dict['value']);
  }
}
