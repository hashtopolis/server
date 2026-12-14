<?php

namespace Hashtopolis\inc\agent;

class PQueryCheckClientVersion extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::VERSION]) || !isset($QUERY[self::TYPE])) {
      return false;
    }
    return true;
  }

  public const VERSION = "version";
  public const TYPE    = "type";
}
