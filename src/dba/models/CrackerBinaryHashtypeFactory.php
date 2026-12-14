<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<CrackerBinaryHashtype>
 */
class CrackerBinaryHashtypeFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "CrackerBinaryHashtype";
  }

  public function getModelTable(): string {
    return "CrackerBinaryHashtype";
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
   * @return CrackerBinaryHashtype
   */
  public function getNullObject(): CrackerBinaryHashtype {
    return new CrackerBinaryHashtype(-1, null, null);
  }

  /**
   * @param array $dict
   * @return CrackerBinaryHashtype
   */
  public function createObjectFromDict(array $dict): CrackerBinaryHashtype {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new CrackerBinaryHashtype($dict['crackerbinaryhashtypeid'], $dict['crackerbinaryid'], $dict['hashtypeid']);
  }
}
