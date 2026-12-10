<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Assignment>
 */
class AssignmentFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Assignment";
  }

  public function getModelTable(): string {
    return "Assignment";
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
   * @return Assignment
   */
  public function getNullObject(): Assignment {
    return new Assignment(-1, null, null, null);
  }

  /**
   * @param array $dict
   * @return Assignment
   */
  public function createObjectFromDict(array $dict): Assignment {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Assignment($dict['assignmentid'], $dict['taskid'], $dict['agentid'], $dict['benchmark']);
  }
}
