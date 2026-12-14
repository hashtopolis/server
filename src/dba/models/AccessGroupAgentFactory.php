<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AccessGroupAgent>
 */
class AccessGroupAgentFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AccessGroupAgent";
  }

  public function getModelTable(): string {
    return "AccessGroupAgent";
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
   * @return AccessGroupAgent
   */
  public function getNullObject(): AccessGroupAgent {
    return new AccessGroupAgent(-1, null, null);
  }

  /**
   * @param array $dict
   * @return AccessGroupAgent
   */
  public function createObjectFromDict(array $dict): AccessGroupAgent {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AccessGroupAgent($dict['accessgroupagentid'], $dict['accessgroupid'], $dict['agentid']);
  }
}
