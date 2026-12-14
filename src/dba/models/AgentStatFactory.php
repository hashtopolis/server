<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AgentStat>
 */
class AgentStatFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AgentStat";
  }

  public function getModelTable(): string {
    return "AgentStat";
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
   * @return AgentStat
   */
  public function getNullObject(): AgentStat {
    return new AgentStat(-1, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return AgentStat
   */
  public function createObjectFromDict(array $dict): AgentStat {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AgentStat($dict['agentstatid'], $dict['agentid'], $dict['stattype'], $dict['time'], $dict['value']);
  }
}
