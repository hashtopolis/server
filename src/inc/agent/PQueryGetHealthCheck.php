<?php

namespace Hashtopolis\inc\agent;

class PQueryGetHealthCheck extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN])) {
      return false;
    }
    return true;
  }
}
