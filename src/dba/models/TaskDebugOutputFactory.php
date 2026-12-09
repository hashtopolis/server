<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<TaskDebugOutput>
 */
class TaskDebugOutputFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "TaskDebugOutput";
  }

  public function getModelTable(): string {
    return "TaskDebugOutput";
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
   * @return TaskDebugOutput
   */
  public function getNullObject(): TaskDebugOutput {
    return new TaskDebugOutput(-1, null, null);
  }

  /**
   * @param array $dict
   * @return TaskDebugOutput
   */
  public function createObjectFromDict(array $dict): TaskDebugOutput {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new TaskDebugOutput($dict['taskdebugoutputid'], $dict['taskid'], $dict['output']);
  }
}
