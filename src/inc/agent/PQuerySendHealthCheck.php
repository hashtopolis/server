<?php

namespace Hashtopolis\inc\agent;

class PQuerySendHealthCheck extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::CHECK_ID]) || !isset($QUERY[self::NUM_CRACKED]) || !isset($QUERY[self::START]) || !isset($QUERY[self::END]) || !isset($QUERY[self::NUM_GPUS]) || !isset($QUERY[self::ERRORS])) {
      return false;
    }
    return true;
  }

  public const CHECK_ID    = "checkId";
  public const NUM_CRACKED = "numCracked";
  public const START       = "start";
  public const END         = "end";
  public const NUM_GPUS    = "numGpus";
  public const ERRORS      = "errors";
}
