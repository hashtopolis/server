<?php

namespace Hashtopolis\inc\agent;

class PQueryRegister extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::VOUCHER]) || !isset($QUERY[self::AGENT_NAME])) {
      return false;
    }
    return true;
  }

  public const VOUCHER    = "voucher";
  public const AGENT_NAME = "name";
  public const CPU_ONLY   = "cpu-only";
}
