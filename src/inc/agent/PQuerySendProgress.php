<?php

namespace Hashtopolis\inc\agent;

class PQuerySendProgress extends PQuery {
  public static function isValid(array $QUERY): bool {
    if (!isset($QUERY[self::TOKEN]) || !isset($QUERY[self::CHUNK_ID]) || !isset($QUERY[self::KEYSPACE_PROGRESS]) || !isset($QUERY[self::KEYSPACE_PROGRESS]) || !isset($QUERY[self::RELATIVE_PROGRESS]) || !isset($QUERY[self::SPEED]) || !isset($QUERY[self::HASHCAT_STATE]) || !isset($QUERY[self::CRACKED_HASHES])) {
      return false;
    }
    return true;
  }

  public const CHUNK_ID          = "chunkId";
  public const KEYSPACE_PROGRESS = "keyspaceProgress"; // aka curku
  public const RELATIVE_PROGRESS = "relativeProgress";
  public const SPEED             = "speed";
  public const HASHCAT_STATE     = "state";
  public const CRACKED_HASHES    = "cracks";

  // optional
  public const DEBUG_OUTPUT = "debugOutput";
  public const GPU_TEMP     = "gpuTemp";
  public const GPU_UTIL     = "gpuUtil";
  public const CPU_UTIL     = "cpuUtil";
}
