<?php

namespace Hashtopolis\inc\agent;

class PQuerySendKeyspace extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::KEYSPACE]) || !isset($QUERY[self::TASK_ID])) {
      return false;
    }
    return true;
  }

  public const KEYSPACE = "keyspace";
  public const TASK_ID  = "taskId";
}
