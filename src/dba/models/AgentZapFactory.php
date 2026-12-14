<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AgentZap>
 */
class AgentZapFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AgentZap";
  }

  public function getModelTable(): string {
    return "AgentZap";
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
   * @return AgentZap
   */
  public function getNullObject(): AgentZap {
    return new AgentZap(-1, null, null);
  }

  /**
   * @param array $dict
   * @return AgentZap
   */
  public function createObjectFromDict(array $dict): AgentZap {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AgentZap($dict['agentzapid'], $dict['agentid'], $dict['lastzapid']);
  }
}
