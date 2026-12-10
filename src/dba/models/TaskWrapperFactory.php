<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<TaskWrapper>
 */
class TaskWrapperFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "TaskWrapper";
  }

  public function getModelTable(): string {
    return "TaskWrapper";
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
   * @return TaskWrapper
   */
  public function getNullObject(): TaskWrapper {
    return new TaskWrapper(-1, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return TaskWrapper
   */
  public function createObjectFromDict(array $dict): TaskWrapper {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new TaskWrapper($dict['taskwrapperid'], $dict['priority'], $dict['maxagents'], $dict['tasktype'], $dict['hashlistid'], $dict['accessgroupid'], $dict['taskwrappername'], $dict['isarchived'], $dict['cracked']);
  }
}
