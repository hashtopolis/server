<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class TaskWrapperDisplay extends AbstractModel {
  private ?int $taskWrapperId;
  private ?int $taskWrapperPriority;
  private ?int $taskWrapperMaxAgents;
  private ?int $taskType;
  private ?int $hashlistId;
  private ?int $accessGroupId;
  private ?string $taskWrapperName;
  private ?string $displayName;
  private ?int $taskWrapperIsArchived;
  private ?int $cracked;
  private ?int $taskId;
  private ?string $taskName;
  private ?string $color;
  private ?string $attackCmd;
  private ?int $chunkTime;
  private ?int $statusTimer;
  private ?int $keyspace;
  private ?int $keyspaceProgress;
  private ?int $taskPriority;
  private ?int $taskMaxAgents;
  private ?int $isSmall;
  private ?int $isCpuTask;
  private ?int $taskIsArchived;
  private ?int $taskUsePreprocessor;
  private ?string $hashlistName;
  private ?int $hashCount;
  private ?int $hashlistCracked;
  private ?int $hashlistIsSecret;
  private ?int $hashTypeId;
  private ?string $hashTypeDescription;
  private ?string $groupName;

  public function __construct(?int $taskWrapperId, ?int $taskWrapperPriority, ?int $taskWrapperMaxAgents, ?int $taskType, ?int $hashlistId, ?int $accessGroupId, ?string $taskWrapperName, ?string $displayName, ?int $taskWrapperIsArchived, ?int $cracked, ?int $taskId, ?string $taskName, ?string $color, ?string $attackCmd, ?int $chunkTime, ?int $statusTimer, ?int $keyspace, ?int $keyspaceProgress, ?int $taskPriority, ?int $taskMaxAgents, ?int $isSmall, ?int $isCpuTask, ?int $taskIsArchived, ?int $taskUsePreprocessor, ?string $hashlistName, ?int $hashCount, ?int $hashlistCracked, ?int $hashlistIsSecret, ?int $hashTypeId, ?string $hashTypeDescription, ?string $groupName) {
    $this->taskWrapperId = $taskWrapperId;
    $this->taskWrapperPriority = $taskWrapperPriority;
    $this->taskWrapperMaxAgents = $taskWrapperMaxAgents;
    $this->taskType = $taskType;
    $this->hashlistId = $hashlistId;
    $this->accessGroupId = $accessGroupId;
    $this->taskWrapperName = $taskWrapperName;
    $this->displayName = $displayName;
    $this->taskWrapperIsArchived = $taskWrapperIsArchived;
    $this->cracked = $cracked;
    $this->taskId = $taskId;
    $this->taskName = $taskName;
    $this->color = $color;
    $this->attackCmd = $attackCmd;
    $this->chunkTime = $chunkTime;
    $this->statusTimer = $statusTimer;
    $this->keyspace = $keyspace;
    $this->keyspaceProgress = $keyspaceProgress;
    $this->taskPriority = $taskPriority;
    $this->taskMaxAgents = $taskMaxAgents;
    $this->isSmall = $isSmall;
    $this->isCpuTask = $isCpuTask;
    $this->taskIsArchived = $taskIsArchived;
    $this->taskUsePreprocessor = $taskUsePreprocessor;
    $this->hashlistName = $hashlistName;
    $this->hashCount = $hashCount;
    $this->hashlistCracked = $hashlistCracked;
    $this->hashlistIsSecret = $hashlistIsSecret;
    $this->hashTypeId = $hashTypeId;
    $this->hashTypeDescription = $hashTypeDescription;
    $this->groupName = $groupName;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['taskWrapperId'] = $this->taskWrapperId;
    $dict['taskWrapperPriority'] = $this->taskWrapperPriority;
    $dict['taskWrapperMaxAgents'] = $this->taskWrapperMaxAgents;
    $dict['taskType'] = $this->taskType;
    $dict['hashlistId'] = $this->hashlistId;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['taskWrapperName'] = $this->taskWrapperName;
    $dict['displayName'] = $this->displayName;
    $dict['taskWrapperIsArchived'] = $this->taskWrapperIsArchived;
    $dict['cracked'] = $this->cracked;
    $dict['taskId'] = $this->taskId;
    $dict['taskName'] = $this->taskName;
    $dict['color'] = $this->color;
    $dict['attackCmd'] = $this->attackCmd;
    $dict['chunkTime'] = $this->chunkTime;
    $dict['statusTimer'] = $this->statusTimer;
    $dict['keyspace'] = $this->keyspace;
    $dict['keyspaceProgress'] = $this->keyspaceProgress;
    $dict['taskPriority'] = $this->taskPriority;
    $dict['taskMaxAgents'] = $this->taskMaxAgents;
    $dict['isSmall'] = $this->isSmall;
    $dict['isCpuTask'] = $this->isCpuTask;
    $dict['taskIsArchived'] = $this->taskIsArchived;
    $dict['taskUsePreprocessor'] = $this->taskUsePreprocessor;
    $dict['hashlistName'] = $this->hashlistName;
    $dict['hashCount'] = $this->hashCount;
    $dict['hashlistCracked'] = $this->hashlistCracked;
    $dict['hashlistIsSecret'] = $this->hashlistIsSecret;
    $dict['hashTypeId'] = $this->hashTypeId;
    $dict['hashTypeDescription'] = $this->hashTypeDescription;
    $dict['groupName'] = $this->groupName;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['taskWrapperId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "taskWrapperId", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperPriority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskWrapperPriority", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperMaxAgents'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskWrapperMaxAgents", "public" => false, "dba_mapping" => false];
    $dict['taskType'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [0 => "TaskType is Task", 1 => "TaskType is Supertask", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskType", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskWrapperName", "public" => false, "dba_mapping" => false];
    $dict['displayName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "displayName", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperIsArchived'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskWrapperIsArchived", "public" => false, "dba_mapping" => false];
    $dict['cracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "cracked", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['taskName'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "taskName", "public" => false, "dba_mapping" => false];
    $dict['color'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "color", "public" => false, "dba_mapping" => false];
    $dict['attackCmd'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "attackCmd", "public" => false, "dba_mapping" => false];
    $dict['chunkTime'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkTime", "public" => false, "dba_mapping" => false];
    $dict['statusTimer'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "statusTimer", "public" => false, "dba_mapping" => false];
    $dict['keyspace'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "keyspace", "public" => false, "dba_mapping" => false];
    $dict['keyspaceProgress'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "keyspaceProgress", "public" => false, "dba_mapping" => false];
    $dict['taskPriority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "taskPriority", "public" => false, "dba_mapping" => false];
    $dict['taskMaxAgents'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "taskMaxAgents", "public" => false, "dba_mapping" => false];
    $dict['isSmall'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSmall", "public" => false, "dba_mapping" => false];
    $dict['isCpuTask'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isCpuTask", "public" => false, "dba_mapping" => false];
    $dict['taskIsArchived'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskIsArchived", "public" => false, "dba_mapping" => false];
    $dict['taskUsePreprocessor'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "preprocessorId", "public" => false, "dba_mapping" => false];
    $dict['hashlistName'] = ['read_only' => true, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashlistName", "public" => false, "dba_mapping" => false];
    $dict['hashCount'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashCount", "public" => false, "dba_mapping" => false];
    $dict['hashlistCracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashlistCracked", "public" => false, "dba_mapping" => false];
    $dict['hashlistIsSecret'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashlistIsSecret", "public" => false, "dba_mapping" => false];
    $dict['hashTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashTypeId", "public" => false, "dba_mapping" => false];
    $dict['hashTypeDescription'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashTypeDescription", "public" => false, "dba_mapping" => false];
    $dict['groupName'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "groupName", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "taskWrapperId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->taskWrapperId;
  }

  public function getId(): ?int {
    return $this->taskWrapperId;
  }

  public function setId($id): void {
    $this->taskWrapperId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTaskWrapperPriority(): ?int {
    return $this->taskWrapperPriority;
  }

  public function setTaskWrapperPriority(?int $taskWrapperPriority): void {
    $this->taskWrapperPriority = $taskWrapperPriority;
  }

  public function getTaskWrapperMaxAgents(): ?int {
    return $this->taskWrapperMaxAgents;
  }

  public function setTaskWrapperMaxAgents(?int $taskWrapperMaxAgents): void {
    $this->taskWrapperMaxAgents = $taskWrapperMaxAgents;
  }

  public function getTaskType(): ?int {
    return $this->taskType;
  }

  public function setTaskType(?int $taskType): void {
    $this->taskType = $taskType;
  }

  public function getHashlistId(): ?int {
    return $this->hashlistId;
  }

  public function setHashlistId(?int $hashlistId): void {
    $this->hashlistId = $hashlistId;
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public function getTaskWrapperName(): ?string {
    return $this->taskWrapperName;
  }

  public function setTaskWrapperName(?string $taskWrapperName): void {
    $this->taskWrapperName = $taskWrapperName;
  }

  public function getDisplayName(): ?string {
    return $this->displayName;
  }

  public function setDisplayName(?string $displayName): void {
    $this->displayName = $displayName;
  }

  public function getTaskWrapperIsArchived(): ?int {
    return $this->taskWrapperIsArchived;
  }

  public function setTaskWrapperIsArchived(?int $taskWrapperIsArchived): void {
    $this->taskWrapperIsArchived = $taskWrapperIsArchived;
  }

  public function getCracked(): ?int {
    return $this->cracked;
  }

  public function setCracked(?int $cracked): void {
    $this->cracked = $cracked;
  }

  public function getTaskId(): ?int {
    return $this->taskId;
  }

  public function setTaskId(?int $taskId): void {
    $this->taskId = $taskId;
  }

  public function getTaskName(): ?string {
    return $this->taskName;
  }

  public function setTaskName(?string $taskName): void {
    $this->taskName = $taskName;
  }

  public function getColor(): ?string {
    return $this->color;
  }

  public function setColor(?string $color): void {
    $this->color = $color;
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

  public function getTaskPriority(): ?int {
    return $this->taskPriority;
  }

  public function setTaskPriority(?int $taskPriority): void {
    $this->taskPriority = $taskPriority;
  }

  public function getTaskMaxAgents(): ?int {
    return $this->taskMaxAgents;
  }

  public function setTaskMaxAgents(?int $taskMaxAgents): void {
    $this->taskMaxAgents = $taskMaxAgents;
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

  public function getTaskIsArchived(): ?int {
    return $this->taskIsArchived;
  }

  public function setTaskIsArchived(?int $taskIsArchived): void {
    $this->taskIsArchived = $taskIsArchived;
  }

  public function getTaskUsePreprocessor(): ?int {
    return $this->taskUsePreprocessor;
  }

  public function setTaskUsePreprocessor(?int $taskUsePreprocessor): void {
    $this->taskUsePreprocessor = $taskUsePreprocessor;
  }

  public function getHashlistName(): ?string {
    return $this->hashlistName;
  }

  public function setHashlistName(?string $hashlistName): void {
    $this->hashlistName = $hashlistName;
  }

  public function getHashCount(): ?int {
    return $this->hashCount;
  }

  public function setHashCount(?int $hashCount): void {
    $this->hashCount = $hashCount;
  }

  public function getHashlistCracked(): ?int {
    return $this->hashlistCracked;
  }

  public function setHashlistCracked(?int $hashlistCracked): void {
    $this->hashlistCracked = $hashlistCracked;
  }

  public function getHashlistIsSecret(): ?int {
    return $this->hashlistIsSecret;
  }

  public function setHashlistIsSecret(?int $hashlistIsSecret): void {
    $this->hashlistIsSecret = $hashlistIsSecret;
  }

  public function getHashTypeId(): ?int {
    return $this->hashTypeId;
  }

  public function setHashTypeId(?int $hashTypeId): void {
    $this->hashTypeId = $hashTypeId;
  }

  public function getHashTypeDescription(): ?string {
    return $this->hashTypeDescription;
  }

  public function setHashTypeDescription(?string $hashTypeDescription): void {
    $this->hashTypeDescription = $hashTypeDescription;
  }

  public function getGroupName(): ?string {
    return $this->groupName;
  }

  public function setGroupName(?string $groupName): void {
    $this->groupName = $groupName;
  }

  public const TASK_WRAPPER_ID = "taskWrapperId";
  public const TASK_WRAPPER_PRIORITY = "taskWrapperPriority";
  public const TASK_WRAPPER_MAX_AGENTS = "taskWrapperMaxAgents";
  public const TASK_TYPE = "taskType";
  public const HASHLIST_ID = "hashlistId";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const TASK_WRAPPER_NAME = "taskWrapperName";
  public const DISPLAY_NAME = "displayName";
  public const TASK_WRAPPER_IS_ARCHIVED = "taskWrapperIsArchived";
  public const CRACKED = "cracked";
  public const TASK_ID = "taskId";
  public const TASK_NAME = "taskName";
  public const COLOR = "color";
  public const ATTACK_CMD = "attackCmd";
  public const CHUNK_TIME = "chunkTime";
  public const STATUS_TIMER = "statusTimer";
  public const KEYSPACE = "keyspace";
  public const KEYSPACE_PROGRESS = "keyspaceProgress";
  public const TASK_PRIORITY = "taskPriority";
  public const TASK_MAX_AGENTS = "taskMaxAgents";
  public const IS_SMALL = "isSmall";
  public const IS_CPU_TASK = "isCpuTask";
  public const TASK_IS_ARCHIVED = "taskIsArchived";
  public const TASK_USE_PREPROCESSOR = "taskUsePreprocessor";
  public const HASHLIST_NAME = "hashlistName";
  public const HASH_COUNT = "hashCount";
  public const HASHLIST_CRACKED = "hashlistCracked";
  public const HASHLIST_IS_SECRET = "hashlistIsSecret";
  public const HASH_TYPE_ID = "hashTypeId";
  public const HASH_TYPE_DESCRIPTION = "hashTypeDescription";
  public const GROUP_NAME = "groupName";

  public const PERM_CREATE = "permTaskWrapperDisplayCreate";
  public const PERM_READ = "permTaskWrapperDisplayRead";
  public const PERM_UPDATE = "permTaskWrapperDisplayUpdate";
  public const PERM_DELETE = "permTaskWrapperDisplayDelete";
}
