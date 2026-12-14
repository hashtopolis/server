<?php

namespace Hashtopolis\inc\agent;

class PQueryClientError extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::TASK_ID]) || !isset($QUERY[self::MESSAGE])) {
      return false;
    }
    return true;
  }

  public const TASK_ID  = "taskId";
  public const MESSAGE  = "message";
  public const CHUNK_ID = "chunkId";
}
