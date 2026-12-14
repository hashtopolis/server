<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Agent>
 */
class AgentFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Agent";
  }

  public function getModelTable(): string {
    return "Agent";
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
   * @return Agent
   */
  public function getNullObject(): Agent {
    return new Agent(-1, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Agent
   */
  public function createObjectFromDict(array $dict): Agent {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Agent($dict['agentid'], $dict['agentname'], $dict['uid'], $dict['os'], $dict['devices'], $dict['cmdpars'], $dict['ignoreerrors'], $dict['isactive'], $dict['istrusted'], $dict['token'], $dict['lastact'], $dict['lasttime'], $dict['lastip'], $dict['userid'], $dict['cpuonly'], $dict['clientsignature']);
  }
}
