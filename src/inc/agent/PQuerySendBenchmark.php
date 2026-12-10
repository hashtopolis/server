<?php

namespace Hashtopolis\inc\agent;

class PQuerySendBenchmark extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::TASK_ID]) || !isset($QUERY[self::TYPE]) || !isset($QUERY[self::RESULT])) {
      return false;
    }
    return true;
  }

  public const TASK_ID = "taskId";
  public const TYPE    = "type";
  public const RESULT  = "result";
}
