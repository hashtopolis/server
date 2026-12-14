<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Chunk extends AbstractModel {
  private ?int $chunkId;
  private ?int $taskId;
  private ?int $skip;
  private ?int $length;
  private ?int $agentId;
  private ?int $dispatchTime;
  private ?int $solveTime;
  private ?int $checkpoint;
  private ?int $progress;
  private ?int $state;
  private ?int $cracked;
  private ?int $speed;

  public function __construct(?int $chunkId, ?int $taskId, ?int $skip, ?int $length, ?int $agentId, ?int $dispatchTime, ?int $solveTime, ?int $checkpoint, ?int $progress, ?int $state, ?int $cracked, ?int $speed) {
    $this->chunkId = $chunkId;
    $this->taskId = $taskId;
    $this->skip = $skip;
    $this->length = $length;
    $this->agentId = $agentId;
    $this->dispatchTime = $dispatchTime;
    $this->solveTime = $solveTime;
    $this->checkpoint = $checkpoint;
    $this->progress = $progress;
    $this->state = $state;
    $this->cracked = $cracked;
    $this->speed = $speed;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['chunkId'] = $this->chunkId;
    $dict['taskId'] = $this->taskId;
    $dict['skip'] = $this->skip;
    $dict['length'] = $this->length;
    $dict['agentId'] = $this->agentId;
    $dict['dispatchTime'] = $this->dispatchTime;
    $dict['solveTime'] = $this->solveTime;
    $dict['checkpoint'] = $this->checkpoint;
    $dict['progress'] = $this->progress;
    $dict['state'] = $this->state;
    $dict['cracked'] = $this->cracked;
    $dict['speed'] = $this->speed;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['chunkId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "chunkId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['skip'] = ['read_only' => true, "type" => "uint64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "skip", "public" => false, "dba_mapping" => false];
    $dict['length'] = ['read_only' => true, "type" => "uint64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "length", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['dispatchTime'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "dispatchTime", "public" => false, "dba_mapping" => false];
    $dict['solveTime'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "solveTime", "public" => false, "dba_mapping" => false];
    $dict['checkpoint'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "checkpoint", "public" => false, "dba_mapping" => false];
    $dict['progress'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "progress", "public" => false, "dba_mapping" => false];
    $dict['state'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [0 => "Init", 1 => "Autotune", 2 => "Selftest", 3 => "Running", 4 => "Paused", 5 => "Exhausted", 6 => "Cracked", 7 => "Aborted", 8 => "Quit", 9 => "Bypass", 10 => "Aborted at checkpoint", 11 => "Aborted at runtime", 13 => "Error", 14 => "Aborted at finish", 16 => "Autodetect", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "state", "public" => false, "dba_mapping" => false];
    $dict['cracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "cracked", "public" => false, "dba_mapping" => false];
    $dict['speed'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "speed", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "chunkId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->chunkId;
  }

  public function getId(): ?int {
    return $this->chunkId;
  }

  public function setId($id): void {
    $this->chunkId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTaskId(): ?int {
    return $this->taskId;
  }

  public function setTaskId(?int $taskId): void {
    $this->taskId = $taskId;
  }

  public function getSkip(): ?int {
    return $this->skip;
  }

  public function setSkip(?int $skip): void {
    $this->skip = $skip;
  }

  public function getLength(): ?int {
    return $this->length;
  }

  public function setLength(?int $length): void {
    $this->length = $length;
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getDispatchTime(): ?int {
    return $this->dispatchTime;
  }

  public function setDispatchTime(?int $dispatchTime): void {
    $this->dispatchTime = $dispatchTime;
  }

  public function getSolveTime(): ?int {
    return $this->solveTime;
  }

  public function setSolveTime(?int $solveTime): void {
    $this->solveTime = $solveTime;
  }

  public function getCheckpoint(): ?int {
    return $this->checkpoint;
  }

  public function setCheckpoint(?int $checkpoint): void {
    $this->checkpoint = $checkpoint;
  }

  public function getProgress(): ?int {
    return $this->progress;
  }

  public function setProgress(?int $progress): void {
    $this->progress = $progress;
  }

  public function getState(): ?int {
    return $this->state;
  }

  public function setState(?int $state): void {
    $this->state = $state;
  }

  public function getCracked(): ?int {
    return $this->cracked;
  }

  public function setCracked(?int $cracked): void {
    $this->cracked = $cracked;
  }

  public function getSpeed(): ?int {
    return $this->speed;
  }

  public function setSpeed(?int $speed): void {
    $this->speed = $speed;
  }

  public const CHUNK_ID = "chunkId";
  public const TASK_ID = "taskId";
  public const SKIP = "skip";
  public const LENGTH = "length";
  public const AGENT_ID = "agentId";
  public const DISPATCH_TIME = "dispatchTime";
  public const SOLVE_TIME = "solveTime";
  public const CHECKPOINT = "checkpoint";
  public const PROGRESS = "progress";
  public const STATE = "state";
  public const CRACKED = "cracked";
  public const SPEED = "speed";

  public const PERM_CREATE = "permChunkCreate";
  public const PERM_READ = "permChunkRead";
  public const PERM_UPDATE = "permChunkUpdate";
  public const PERM_DELETE = "permChunkDelete";
}
