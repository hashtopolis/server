<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<RegVoucher>
 */
class RegVoucherFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "RegVoucher";
  }

  public function getModelTable(): string {
    return "RegVoucher";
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
   * @return RegVoucher
   */
  public function getNullObject(): RegVoucher {
    return new RegVoucher(-1, null, null);
  }

  /**
   * @param array $dict
   * @return RegVoucher
   */
  public function createObjectFromDict(array $dict): RegVoucher {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new RegVoucher($dict['regvoucherid'], $dict['voucher'], $dict['time']);
  }
}
