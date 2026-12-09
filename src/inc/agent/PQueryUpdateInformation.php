<?php

namespace Hashtopolis\inc\agent;

class PQueryUpdateInformation extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::DEVICES]) || !isset($QUERY[self::UID]) || !isset($QUERY[self::OPERATING_SYSTEM])) {
      return false;
    }
    return true;
  }

  public const DEVICES          = "devices";
  public const UID              = "uid";
  public const OPERATING_SYSTEM = "os";
}
