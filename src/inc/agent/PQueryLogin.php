<?php

namespace Hashtopolis\inc\agent;

class PQueryLogin extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::CLIENT_SIGNATURE])) {
      return false;
    }
    return true;
  }

  public const CLIENT_SIGNATURE = "clientSignature";
}
