<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Task extends AbstractModel {
  private ?int $taskId;
  private ?string $taskName;
  private ?string $attackCmd;
  private ?int $chunkTime;
  private ?int $statusTimer;
  private ?int $keyspace;
  private ?int $keyspaceProgress;
  private ?int $priority;
  private ?int $maxAgents;
  private ?string $color;
  private ?int $isSmall;
  private ?int $isCpuTask;
  private ?int $useNewBench;
  private ?int $skipKeyspace;
  private ?int $crackerBinaryId;
  private ?int $crackerBinaryTypeId;
  private ?int $taskWrapperId;
  private ?int $isArchived;
  private ?string $notes;
  private ?int $staticChunks;
  private ?int $chunkSize;
  private ?int $forcePipe;
  private ?int $usePreprocessor;
  private ?string $preprocessorCommand;

  public function __construct(?int $taskId, ?string $taskName, ?string $attackCmd, ?int $chunkTime, ?int $statusTimer, ?int $keyspace, ?int $keyspaceProgress, ?int $priority, ?int $maxAgents, ?string $color, ?int $isSmall, ?int $isCpuTask, ?int $useNewBench, ?int $skipKeyspace, ?int $crackerBinaryId, ?int $crackerBinaryTypeId, ?int $taskWrapperId, ?int $isArchived, ?string $notes, ?int $staticChunks, ?int $chunkSize, ?int $forcePipe, ?int $usePreprocessor, ?string $preprocessorCommand) {
    $this->taskId = $taskId;
    $this->taskName = $taskName;
    $this->attackCmd = $attackCmd;
    $this->chunkTime = $chunkTime;
    $this->statusTimer = $statusTimer;
    $this->keyspace = $keyspace;
    $this->keyspaceProgress = $keyspaceProgress;
    $this->priority = $priority;
    $this->maxAgents = $maxAgents;
    $this->color = $color;
    $this->isSmall = $isSmall;
    $this->isCpuTask = $isCpuTask;
    $this->useNewBench = $useNewBench;
    $this->skipKeyspace = $skipKeyspace;
    $this->crackerBinaryId = $crackerBinaryId;
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
    $this->taskWrapperId = $taskWrapperId;
    $this->isArchived = $isArchived;
    $this->notes = $notes;
    $this->staticChunks = $staticChunks;
    $this->chunkSize = $chunkSize;
    $this->forcePipe = $forcePipe;
    $this->usePreprocessor = $usePreprocessor;
    $this->preprocessorCommand = $preprocessorCommand;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['taskId'] = $this->taskId;
    $dict['taskName'] = $this->taskName;
    $dict['attackCmd'] = $this->attackCmd;
    $dict['chunkTime'] = $this->chunkTime;
    $dict['statusTimer'] = $this->statusTimer;
    $dict['keyspace'] = $this->keyspace;
    $dict['keyspaceProgress'] = $this->keyspaceProgress;
    $dict['priority'] = $this->priority;
    $dict['maxAgents'] = $this->maxAgents;
    $dict['color'] = $this->color;
    $dict['isSmall'] = $this->isSmall;
    $dict['isCpuTask'] = $this->isCpuTask;
    $dict['useNewBench'] = $this->useNewBench;
    $dict['skipKeyspace'] = $this->skipKeyspace;
    $dict['crackerBinaryId'] = $this->crackerBinaryId;
    $dict['crackerBinaryTypeId'] = $this->crackerBinaryTypeId;
    $dict['taskWrapperId'] = $this->taskWrapperId;
    $dict['isArchived'] = $this->isArchived;
    $dict['notes'] = $this->notes;
    $dict['staticChunks'] = $this->staticChunks;
    $dict['chunkSize'] = $this->chunkSize;
    $dict['forcePipe'] = $this->forcePipe;
    $dict['usePreprocessor'] = $this->usePreprocessor;
    $dict['preprocessorCommand'] = $this->preprocessorCommand;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['taskName'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskName", "public" => false, "dba_mapping" => false];
    $dict['attackCmd'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "attackCmd", "public" => false, "dba_mapping" => false];
    $dict['chunkTime'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkTime", "public" => false, "dba_mapping" => false];
    $dict['statusTimer'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "statusTimer", "public" => false, "dba_mapping" => false];
    $dict['keyspace'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "keyspace", "public" => false, "dba_mapping" => false];
    $dict['keyspaceProgress'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "keyspaceProgress", "public" => false, "dba_mapping" => false];
    $dict['priority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "priority", "public" => false, "dba_mapping" => false];
    $dict['maxAgents'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "maxAgents", "public" => false, "dba_mapping" => false];
    $dict['color'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "color", "public" => false, "dba_mapping" => false];
    $dict['isSmall'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSmall", "public" => false, "dba_mapping" => false];
    $dict['isCpuTask'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isCpuTask", "public" => false, "dba_mapping" => false];
    $dict['useNewBench'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "useNewBench", "public" => false, "dba_mapping" => false];
    $dict['skipKeyspace'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "skipKeyspace", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryId", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryTypeId", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskWrapperId", "public" => false, "dba_mapping" => false];
    $dict['isArchived'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isArchived", "public" => false, "dba_mapping" => false];
    $dict['notes'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "notes", "public" => false, "dba_mapping" => false];
    $dict['staticChunks'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "staticChunks", "public" => false, "dba_mapping" => false];
    $dict['chunkSize'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkSize", "public" => false, "dba_mapping" => false];
    $dict['forcePipe'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "forcePipe", "public" => false, "dba_mapping" => false];
    $dict['usePreprocessor'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "preprocessorId", "public" => false, "dba_mapping" => false];
    $dict['preprocessorCommand'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "preprocessorCommand", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "taskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->taskId;
  }

  public function getId(): ?int {
    return $this->taskId;
  }

  public function setId($id): void {
    $this->taskId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTaskName(): ?string {
    return $this->taskName;
  }

  public function setTaskName(?string $taskName): void {
    $this->taskName = $taskName;
  }

  public function getAttackCmd(): ?string {
    return $this->attackCmd;
  }

  public function setAttackCmd(?string $attackCmd): void {
    $this->attackCmd = $attackCmd;
  }

  public function getChunkTime(): ?int {
    return $this->chunkTime;
  }

  public function setChunkTime(?int $chunkTime): void {
    $this->chunkTime = $chunkTime;
  }

  public function getStatusTimer(): ?int {
    return $this->statusTimer;
  }

  public function setStatusTimer(?int $statusTimer): void {
    $this->statusTimer = $statusTimer;
  }

  public function getKeyspace(): ?int {
    return $this->keyspace;
  }

  public function setKeyspace(?int $keyspace): void {
    $this->keyspace = $keyspace;
  }

  public function getKeyspaceProgress(): ?int {
    return $this->keyspaceProgress;
  }

  public function setKeyspaceProgress(?int $keyspaceProgress): void {
    $this->keyspaceProgress = $keyspaceProgress;
  }

  public function getPriority(): ?int {
    return $this->priority;
  }

  public function setPriority(?int $priority): void {
    $this->priority = $priority;
  }

  public function getMaxAgents(): ?int {
    return $this->maxAgents;
  }

  public function setMaxAgents(?int $maxAgents): void {
    $this->maxAgents = $maxAgents;
  }

  public function getColor(): ?string {
    return $this->color;
  }

  public function setColor(?string $color): void {
    $this->color = $color;
  }

  public function getIsSmall(): ?int {
    return $this->isSmall;
  }

  public function setIsSmall(?int $isSmall): void {
    $this->isSmall = $isSmall;
  }

  public function getIsCpuTask(): ?int {
    return $this->isCpuTask;
  }

  public function setIsCpuTask(?int $isCpuTask): void {
    $this->isCpuTask = $isCpuTask;
  }

  public function getUseNewBench(): ?int {
    return $this->useNewBench;
  }

  public function setUseNewBench(?int $useNewBench): void {
    $this->useNewBench = $useNewBench;
  }

  public function getSkipKeyspace(): ?int {
    return $this->skipKeyspace;
  }

  public function setSkipKeyspace(?int $skipKeyspace): void {
    $this->skipKeyspace = $skipKeyspace;
  }

  public function getCrackerBinaryId(): ?int {
    return $this->crackerBinaryId;
  }

  public function setCrackerBinaryId(?int $crackerBinaryId): void {
    $this->crackerBinaryId = $crackerBinaryId;
  }

  public function getCrackerBinaryTypeId(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function setCrackerBinaryTypeId(?int $crackerBinaryTypeId): void {
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public function getTaskWrapperId(): ?int {
    return $this->taskWrapperId;
  }

  public function setTaskWrapperId(?int $taskWrapperId): void {
    $this->taskWrapperId = $taskWrapperId;
  }

  public function getIsArchived(): ?int {
    return $this->isArchived;
  }

  public function setIsArchived(?int $isArchived): void {
    $this->isArchived = $isArchived;
  }

  public function getNotes(): ?string {
    return $this->notes;
  }

  public function setNotes(?string $notes): void {
    $this->notes = $notes;
  }

  public function getStaticChunks(): ?int {
    return $this->staticChunks;
  }

  public function setStaticChunks(?int $staticChunks): void {
    $this->staticChunks = $staticChunks;
  }

  public function getChunkSize(): ?int {
    return $this->chunkSize;
  }

  public function setChunkSize(?int $chunkSize): void {
    $this->chunkSize = $chunkSize;
  }

  public function getForcePipe(): ?int {
    return $this->forcePipe;
  }

  public function setForcePipe(?int $forcePipe): void {
    $this->forcePipe = $forcePipe;
  }

  public function getUsePreprocessor(): ?int {
    return $this->usePreprocessor;
  }

  public function setUsePreprocessor(?int $usePreprocessor): void {
    $this->usePreprocessor = $usePreprocessor;
  }

  public function getPreprocessorCommand(): ?string {
    return $this->preprocessorCommand;
  }

  public function setPreprocessorCommand(?string $preprocessorCommand): void {
    $this->preprocessorCommand = $preprocessorCommand;
  }

  public const TASK_ID = "taskId";
  public const TASK_NAME = "taskName";
  public const ATTACK_CMD = "attackCmd";
  public const CHUNK_TIME = "chunkTime";
  public const STATUS_TIMER = "statusTimer";
  public const KEYSPACE = "keyspace";
  public const KEYSPACE_PROGRESS = "keyspaceProgress";
  public const PRIORITY = "priority";
  public const MAX_AGENTS = "maxAgents";
  public const COLOR = "color";
  public const IS_SMALL = "isSmall";
  public const IS_CPU_TASK = "isCpuTask";
  public const USE_NEW_BENCH = "useNewBench";
  public const SKIP_KEYSPACE = "skipKeyspace";
  public const CRACKER_BINARY_ID = "crackerBinaryId";
  public const CRACKER_BINARY_TYPE_ID = "crackerBinaryTypeId";
  public const TASK_WRAPPER_ID = "taskWrapperId";
  public const IS_ARCHIVED = "isArchived";
  public const NOTES = "notes";
  public const STATIC_CHUNKS = "staticChunks";
  public const CHUNK_SIZE = "chunkSize";
  public const FORCE_PIPE = "forcePipe";
  public const USE_PREPROCESSOR = "usePreprocessor";
  public const PREPROCESSOR_COMMAND = "preprocessorCommand";

  public const PERM_CREATE = "permTaskCreate";
  public const PERM_READ = "permTaskRead";
  public const PERM_UPDATE = "permTaskUpdate";
  public const PERM_DELETE = "permTaskDelete";
}
