<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<LogEntry>
 */
class LogEntryFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "LogEntry";
  }

  public function getModelTable(): string {
    return "LogEntry";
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
   * @return LogEntry
   */
  public function getNullObject(): LogEntry {
    return new LogEntry(-1, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return LogEntry
   */
  public function createObjectFromDict(array $dict): LogEntry {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new LogEntry($dict['logentryid'], $dict['issuer'], $dict['issuerid'], $dict['level'], $dict['message'], $dict['time']);
  }
}
