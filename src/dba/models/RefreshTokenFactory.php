<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<RefreshToken>
 */
class RefreshTokenFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "RefreshToken";
  }

  public function getModelTable(): string {
    return "RefreshToken";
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
   * @return RefreshToken
   */
  public function getNullObject(): RefreshToken {
    return new RefreshToken(-1, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return RefreshToken
   */
  public function createObjectFromDict(array $dict): RefreshToken {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new RefreshToken($dict['refreshtokenid'], $dict['userid'], $dict['tokenhash'], $dict['familyid'], $dict['issuedat'], $dict['endvalid'], $dict['usedat'], $dict['isrevoked']);
  }
}
