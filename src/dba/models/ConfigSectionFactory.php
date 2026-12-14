<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<ConfigSection>
 */
class ConfigSectionFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "ConfigSection";
  }

  public function getModelTable(): string {
    return "ConfigSection";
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
   * @return ConfigSection
   */
  public function getNullObject(): ConfigSection {
    return new ConfigSection(-1, null);
  }

  /**
   * @param array $dict
   * @return ConfigSection
   */
  public function createObjectFromDict(array $dict): ConfigSection {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new ConfigSection($dict['configsectionid'], $dict['sectionname']);
  }
}
