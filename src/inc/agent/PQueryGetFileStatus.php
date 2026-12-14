<?php

namespace Hashtopolis\inc\agent;

class PQueryGetFileStatus extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN])) {
      return false;
    }
    return true;
  }
}
