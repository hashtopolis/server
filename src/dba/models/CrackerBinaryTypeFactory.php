<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<CrackerBinaryType>
 */
class CrackerBinaryTypeFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "CrackerBinaryType";
  }

  public function getModelTable(): string {
    return "CrackerBinaryType";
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
   * @return CrackerBinaryType
   */
  public function getNullObject(): CrackerBinaryType {
    return new CrackerBinaryType(-1, null, null);
  }

  /**
   * @param array $dict
   * @return CrackerBinaryType
   */
  public function createObjectFromDict(array $dict): CrackerBinaryType {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new CrackerBinaryType($dict['crackerbinarytypeid'], $dict['typename'], $dict['ischunkingavailable']);
  }
}
