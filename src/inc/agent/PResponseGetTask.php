<?php

namespace Hashtopolis\inc\agent;

class PResponseGetTask extends PResponse {
  public const TASK_ID              = "taskId";
  public const CRACKER_ID           = "crackerId";
  public const ATTACK_COMMAND       = "attackcmd";
  public const CMD_PARAMETERS       = "cmdpars";
  public const HASHLIST_ID          = "hashlistId";
  public const BENCHMARK            = "bench";
  public const STATUS_TIMER         = "statustimer";
  public const FILES                = "files";
  public const BENCHTYPE            = "benchType";
  public const HASHLIST_ALIAS       = "hashlistAlias";
  public const KEYSPACE             = "keyspace";
  public const REASON               = "reason";
  public const USE_PREPROCESSOR     = "usePreprocessor";
  public const PREPROCESSOR         = "preprocessor";
  public const PREPROCESSOR_COMMAND = "preprocessorCommand";
  public const ENFORCE_PIPE         = "enforcePipe";
  public const SLOW_HASH            = "slowHash";
  public const USE_BRAIN            = "useBrain";
  public const BRAIN_HOST           = "brainHost";
  public const BRAIN_PORT           = "brainPort";
  public const BRAIN_PASS           = "brainPass";
  public const BRAIN_FEATURES       = "brainFeatures";
}
