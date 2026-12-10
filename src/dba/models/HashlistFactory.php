<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Hashlist>
 */
class HashlistFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Hashlist";
  }

  public function getModelTable(): string {
    return "Hashlist";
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
   * @return Hashlist
   */
  public function getNullObject(): Hashlist {
    return new Hashlist(-1, null, null, null, null, null, null, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Hashlist
   */
  public function createObjectFromDict(array $dict): Hashlist {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Hashlist($dict['hashlistid'], $dict['hashlistname'], $dict['format'], $dict['hashtypeid'], $dict['hashcount'], $dict['saltseparator'], $dict['cracked'], $dict['issecret'], $dict['hexsalt'], $dict['issalted'], $dict['accessgroupid'], $dict['notes'], $dict['brainid'], $dict['brainfeatures'], $dict['isarchived']);
  }
}
