<?php

namespace Hashtopolis\inc\defines;

class UResponseTask extends UResponse {
  public const TASKS              = "tasks";
  public const TASKS_ID           = "taskId";
  public const TASKS_SUPERTASK_ID = "supertaskId";
  public const TASKS_NAME         = "name";
  public const TASKS_TYPE         = "type";
  public const TASKS_HASHLIST     = "hashlistId";
  public const TASKS_PRIORITY     = "priority";
  public const TASKS_MAX_AGENTS   = "maxAgents";
  public const TASKS_IS_COMPLETE  = "isComplete";

  public const TASK_ID                   = "taskId";
  public const TASK_NAME                 = "name";
  public const TASK_ATTACK               = "attack";
  public const TASK_CHUNKSIZE            = "chunksize";
  public const TASK_COLOR                = "color";
  public const TASK_BENCH_TYPE           = "benchmarkType";
  public const TASK_STATUS               = "statusTimer";
  public const TASK_PRIORITY             = "priority";
  public const TASK_MAX_AGENTS           = "maxAgents";
  public const TASK_CPU_ONLY             = "isCpuOnly";
  public const TASK_SMALL                = "isSmall";
  public const TASK_ARCHIVED             = "isArchived";
  public const TASK_SKIP                 = "skipKeyspace";
  public const TASK_KEYSPACE             = "keyspace";
  public const TASK_DISPATCHED           = "dispatched";
  public const TASK_SEARCHED             = "searched";
  public const TASK_SPEED                = "speed";
  public const TASK_HASHLIST             = "hashlistId";
  public const TASK_IMAGE                = "imageUrl";
  public const TASK_FILES                = "files";
  public const TASK_FILES_ID             = "fileId";
  public const TASK_FILES_NAME           = "filename";
  public const TASK_FILES_SIZE           = "size";
  public const TASK_AGENTS               = "agents";
  public const TASK_AGENTS_ID            = "agentId";
  public const TASK_AGENTS_BENCHMARK     = "benchmark";
  public const TASK_AGENTS_SPEED         = "speed";
  public const TASK_CHUNKS               = "chunkIds";
  public const TASK_USE_PREPROCESSOR     = "usePreprocessor";
  public const TASK_PREPROCESSOR_ID      = "preprocessorId";
  public const TASK_PREPROCESSOR_COMMAND = "preprocessorCommand";

  public const SUBTASKS = "subtasks";

  public const PRETASKS            = "pretasks";
  public const PRETASKS_ID         = "pretaskId";
  public const PRETASKS_NAME       = "name";
  public const PRETASKS_PRIORITY   = "priority";
  public const PRETASKS_MAX_AGENTS = "maxAgents";

  public const PRETASK_ID         = "pretaskId";
  public const PRETASK_NAME       = "name";
  public const PRETASK_ATTACK     = "attackCmd";
  public const PRETASK_CHUNKSIZE  = "chunksize";
  public const PRETASK_COLOR      = "color";
  public const PRETASK_BENCH_TYPE = "benchmarkType";
  public const PRETASK_STATUS     = "statusTimer";
  public const PRETASK_PRIORITY   = "priority";
  public const PRETASK_MAX_AGENTS = "maxAgents";
  public const PRETASK_CPU_ONLY   = "isCpuOnly";
  public const PRETASK_SMALL      = "isSmall";
  public const PRETASK_FILES      = "files";
  public const PRETASK_FILES_ID   = "fileId";
  public const PRETASK_FILES_NAME = "filename";
  public const PRETASK_FILES_SIZE = "size";

  public const SUPERTASKS      = "supertasks";
  public const SUPERTASKS_ID   = "supertaskId";
  public const SUPERTASKS_NAME = "name";

  public const SUPERTASK_ID         = "supertaskId";
  public const SUPERTASK_NAME       = "name";
  public const SUPERTASK_MAX_AGENTS = "maxAgents";

  public const CHUNK_ID         = "chunkId";
  public const CHUNK_START      = "start";
  public const CHUNK_LENGTH     = "length";
  public const CHUNK_CHECKPOINT = "checkpoint";
  public const CHUNK_PROGRESS   = "progress";
  public const CHUNK_TASK       = "taskId";
  public const CHUNK_AGENT      = "agentId";
  public const CHUNK_DISPATCHED = "dispatchTime";
  public const CHUNK_ACTIVITY   = "lastActivity";
  public const CHUNK_STATE      = "state";
  public const CHUNK_CRACKED    = "cracked";
  public const CHUNK_SPEED      = "speed";

  public const CRACKED       = "cracked";
  public const IS_COMPLETE   = "isComplete";
  public const WORK_POSSIBLE = "workPossible";
}
