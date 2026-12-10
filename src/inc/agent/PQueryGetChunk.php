<?php

namespace Hashtopolis\inc\agent;

class PQueryGetChunk extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::TASK_ID])) {
      return false;
    }
    return true;
  }

  public const TASK_ID = "taskId";
}
