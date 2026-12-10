<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<AgentBinary>
 */
class AgentBinaryFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "AgentBinary";
  }

  public function getModelTable(): string {
    return "AgentBinary";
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
   * @return AgentBinary
   */
  public function getNullObject(): AgentBinary {
    return new AgentBinary(-1, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return AgentBinary
   */
  public function createObjectFromDict(array $dict): AgentBinary {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new AgentBinary($dict['agentbinaryid'], $dict['binarytype'], $dict['version'], $dict['operatingsystems'], $dict['filename'], $dict['updatetrack'], $dict['updateavailable']);
  }
}
