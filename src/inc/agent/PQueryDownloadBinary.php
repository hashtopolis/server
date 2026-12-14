<?php

namespace Hashtopolis\inc\agent;

class PQueryDownloadBinary extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::BINARY_TYPE])) {
      return false;
    }
    return true;
  }

  public const BINARY_TYPE       = "type";
  public const BINARY_VERSION_ID = "binaryVersionId";
  public const PREPROCESSOR_ID   = "preprocessorId";
}
