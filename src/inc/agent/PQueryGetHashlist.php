<?php

namespace Hashtopolis\inc\agent;

class PQueryGetHashlist extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::HASHLIST_ID])) {
      return false;
    }
    return true;
  }

  public const HASHLIST_ID = "hashlistId";
}
