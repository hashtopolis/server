<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class TaskWrapper extends AbstractModel {
  private ?int $taskWrapperId;
  private ?int $priority;
  private ?int $maxAgents;
  private ?int $taskType;
  private ?int $hashlistId;
  private ?int $accessGroupId;
  private ?string $taskWrapperName;
  private ?int $isArchived;
  private ?int $cracked;

  public function __construct(?int $taskWrapperId, ?int $priority, ?int $maxAgents, ?int $taskType, ?int $hashlistId, ?int $accessGroupId, ?string $taskWrapperName, ?int $isArchived, ?int $cracked) {
    $this->taskWrapperId = $taskWrapperId;
    $this->priority = $priority;
    $this->maxAgents = $maxAgents;
    $this->taskType = $taskType;
    $this->hashlistId = $hashlistId;
    $this->accessGroupId = $accessGroupId;
    $this->taskWrapperName = $taskWrapperName;
    $this->isArchived = $isArchived;
    $this->cracked = $cracked;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['taskWrapperId'] = $this->taskWrapperId;
    $dict['priority'] = $this->priority;
    $dict['maxAgents'] = $this->maxAgents;
    $dict['taskType'] = $this->taskType;
    $dict['hashlistId'] = $this->hashlistId;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['taskWrapperName'] = $this->taskWrapperName;
    $dict['isArchived'] = $this->isArchived;
    $dict['cracked'] = $this->cracked;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['taskWrapperId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "taskWrapperId", "public" => false, "dba_mapping" => false];
    $dict['priority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "priority", "public" => false, "dba_mapping" => false];
    $dict['maxAgents'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "maxAgents", "public" => false, "dba_mapping" => false];
    $dict['taskType'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [0 => "TaskType is Task", 1 => "TaskType is Supertask", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskType", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['taskWrapperName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskWrapperName", "public" => false, "dba_mapping" => false];
    $dict['isArchived'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isArchived", "public" => false, "dba_mapping" => false];
    $dict['cracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "cracked", "public" => false, "dba_mapping" => false];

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

  public function getIsArchived(): ?int {
    return $this->isArchived;
  }

  public function setIsArchived(?int $isArchived): void {
    $this->isArchived = $isArchived;
  }

  public function getCracked(): ?int {
    return $this->cracked;
  }

  public function setCracked(?int $cracked): void {
    $this->cracked = $cracked;
  }

  public const TASK_WRAPPER_ID = "taskWrapperId";
  public const PRIORITY = "priority";
  public const MAX_AGENTS = "maxAgents";
  public const TASK_TYPE = "taskType";
  public const HASHLIST_ID = "hashlistId";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const TASK_WRAPPER_NAME = "taskWrapperName";
  public const IS_ARCHIVED = "isArchived";
  public const CRACKED = "cracked";

  public const PERM_CREATE = "permTaskWrapperCreate";
  public const PERM_READ = "permTaskWrapperRead";
  public const PERM_UPDATE = "permTaskWrapperUpdate";
  public const PERM_DELETE = "permTaskWrapperDelete";
}
