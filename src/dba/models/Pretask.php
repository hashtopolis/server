<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Pretask extends AbstractModel {
  private ?int $pretaskId;
  private ?string $taskName;
  private ?string $attackCmd;
  private ?int $chunkTime;
  private ?int $statusTimer;
  private ?string $color;
  private ?int $isSmall;
  private ?int $isCpuTask;
  private ?int $useNewBench;
  private ?int $priority;
  private ?int $maxAgents;
  private ?int $isMaskImport;
  private ?int $crackerBinaryTypeId;

  public function __construct(?int $pretaskId, ?string $taskName, ?string $attackCmd, ?int $chunkTime, ?int $statusTimer, ?string $color, ?int $isSmall, ?int $isCpuTask, ?int $useNewBench, ?int $priority, ?int $maxAgents, ?int $isMaskImport, ?int $crackerBinaryTypeId) {
    $this->pretaskId = $pretaskId;
    $this->taskName = $taskName;
    $this->attackCmd = $attackCmd;
    $this->chunkTime = $chunkTime;
    $this->statusTimer = $statusTimer;
    $this->color = $color;
    $this->isSmall = $isSmall;
    $this->isCpuTask = $isCpuTask;
    $this->useNewBench = $useNewBench;
    $this->priority = $priority;
    $this->maxAgents = $maxAgents;
    $this->isMaskImport = $isMaskImport;
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['pretaskId'] = $this->pretaskId;
    $dict['taskName'] = $this->taskName;
    $dict['attackCmd'] = $this->attackCmd;
    $dict['chunkTime'] = $this->chunkTime;
    $dict['statusTimer'] = $this->statusTimer;
    $dict['color'] = $this->color;
    $dict['isSmall'] = $this->isSmall;
    $dict['isCpuTask'] = $this->isCpuTask;
    $dict['useNewBench'] = $this->useNewBench;
    $dict['priority'] = $this->priority;
    $dict['maxAgents'] = $this->maxAgents;
    $dict['isMaskImport'] = $this->isMaskImport;
    $dict['crackerBinaryTypeId'] = $this->crackerBinaryTypeId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['pretaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "pretaskId", "public" => false, "dba_mapping" => false];
    $dict['taskName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskName", "public" => false, "dba_mapping" => false];
    $dict['attackCmd'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "attackCmd", "public" => false, "dba_mapping" => false];
    $dict['chunkTime'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkTime", "public" => false, "dba_mapping" => false];
    $dict['statusTimer'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "statusTimer", "public" => false, "dba_mapping" => false];
    $dict['color'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "color", "public" => false, "dba_mapping" => false];
    $dict['isSmall'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSmall", "public" => false, "dba_mapping" => false];
    $dict['isCpuTask'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isCpuTask", "public" => false, "dba_mapping" => false];
    $dict['useNewBench'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "useNewBench", "public" => false, "dba_mapping" => false];
    $dict['priority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "priority", "public" => false, "dba_mapping" => false];
    $dict['maxAgents'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "maxAgents", "public" => false, "dba_mapping" => false];
    $dict['isMaskImport'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isMaskImport", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryTypeId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryTypeId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "pretaskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->pretaskId;
  }

  public function getId(): ?int {
    return $this->pretaskId;
  }

  public function setId($id): void {
    $this->pretaskId = $id;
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

  public function getIsMaskImport(): ?int {
    return $this->isMaskImport;
  }

  public function setIsMaskImport(?int $isMaskImport): void {
    $this->isMaskImport = $isMaskImport;
  }

  public function getCrackerBinaryTypeId(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function setCrackerBinaryTypeId(?int $crackerBinaryTypeId): void {
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public const PRETASK_ID = "pretaskId";
  public const TASK_NAME = "taskName";
  public const ATTACK_CMD = "attackCmd";
  public const CHUNK_TIME = "chunkTime";
  public const STATUS_TIMER = "statusTimer";
  public const COLOR = "color";
  public const IS_SMALL = "isSmall";
  public const IS_CPU_TASK = "isCpuTask";
  public const USE_NEW_BENCH = "useNewBench";
  public const PRIORITY = "priority";
  public const MAX_AGENTS = "maxAgents";
  public const IS_MASK_IMPORT = "isMaskImport";
  public const CRACKER_BINARY_TYPE_ID = "crackerBinaryTypeId";

  public const PERM_CREATE = "permPretaskCreate";
  public const PERM_READ = "permPretaskRead";
  public const PERM_UPDATE = "permPretaskUpdate";
  public const PERM_DELETE = "permPretaskDelete";
}
