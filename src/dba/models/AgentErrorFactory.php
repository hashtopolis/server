<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AgentError>
 */
class AgentErrorFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AgentError";
  }

  public function getModelTable(): string {
    return "AgentError";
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
   * @return AgentError
   */
  public function getNullObject(): AgentError {
    return new AgentError(-1, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return AgentError
   */
  public function createObjectFromDict(array $dict): AgentError {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AgentError($dict['agenterrorid'], $dict['agentid'], $dict['taskid'], $dict['chunkid'], $dict['time'], $dict['error']);
  }
}
