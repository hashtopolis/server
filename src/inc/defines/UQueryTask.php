<?php

namespace Hashtopolis\inc\defines;

class UQueryTask extends UQuery {
  public const TASK_ID      = "taskId";
  public const SUPERTASK_ID = "supertaskId";
  public const PRETASK_ID   = "pretaskId";
  public const CHUNK_ID     = "chunkId";

  public const TASK_NAME                 = "name";
  public const TASK_HASHLIST             = "hashlistId";
  public const TASK_ATTACKCMD            = "attackCmd";
  public const TASK_CHUNKSIZE            = "chunksize";
  public const TASK_STATUS               = "statusTimer";
  public const TASK_BENCHTYPE            = "benchmarkType";
  public const TASK_COLOR                = "color";
  public const TASK_CPU_ONLY             = "isCpuOnly";
  public const TASK_SMALL                = "isSmall";
  public const TASK_SKIP                 = "skip";
  public const TASK_CRACKER_VERSION      = "crackerVersionId";
  public const TASK_FILES                = "files";
  public const TASK_PRIORITY             = "priority";
  public const TASK_MAX_AGENTS           = "maxAgents";
  public const TASK_PRINCE               = "isPrince";  // DEPRECATED
  public const TASK_PREPROCESSOR_COMMAND = "preprocessorCommand";
  public const TASK_PREPROCESSOR         = "preprocessorId";

  public const TASK_CRACKER_TYPE    = "crackerTypeId";
  public const PRETASKS             = "pretasks";
  public const MASKS                = "masks";
  public const TASK_OPTIMIZED       = "optimizedFlag";
  public const AGENT_ID             = "agentId";
  public const SUPERTASK_PRIORITY   = "supertaskPriority";
  public const SUPERTASK_MAX_AGENTS = "supertaskMaxAgents";
  public const SUPERTASK_NAME       = "name";
  public const TASK_BASEFILES       = "basefiles";
  public const TASK_ITERFILES       = "iterfiles";

  public const PRETASK_PRIORITY   = "priority";
  public const PRETASK_MAX_AGENTS = "maxAgents";
  public const PRETASK_NAME       = "name";
  public const PRETASK_COLOR      = "color";
  public const PRETASK_CHUNKSIZE  = "chunksize";
  public const PRETASK_CPU_ONLY   = "isCpuOnly";
  public const PRETASK_SMALL      = "isSmall";
}
