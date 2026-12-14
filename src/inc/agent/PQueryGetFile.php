<?php

namespace Hashtopolis\inc\agent;

class PQueryGetFile extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::TASK_ID]) || !isset($QUERY[self::FILENAME])) {
      return false;
    }
    return true;
  }

  public const TASK_ID  = "taskId";
  public const FILENAME = "file";
}
