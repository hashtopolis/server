<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<CrackerBinary>
 */
class CrackerBinaryFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "CrackerBinary";
  }

  public function getModelTable(): string {
    return "CrackerBinary";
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
   * @return CrackerBinary
   */
  public function getNullObject(): CrackerBinary {
    return new CrackerBinary(-1, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return CrackerBinary
   */
  public function createObjectFromDict(array $dict): CrackerBinary {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new CrackerBinary($dict['crackerbinaryid'], $dict['crackerbinarytypeid'], $dict['version'], $dict['downloadurl'], $dict['binaryname'], $dict['filename'], $dict['accessgroupid']);
  }
}
