<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AgentError extends AbstractModel {
  private ?int $agentErrorId;
  private ?int $agentId;
  private ?int $taskId;
  private ?int $chunkId;
  private ?int $time;
  private ?string $error;

  public function __construct(?int $agentErrorId, ?int $agentId, ?int $taskId, ?int $chunkId, ?int $time, ?string $error) {
    $this->agentErrorId = $agentErrorId;
    $this->agentId = $agentId;
    $this->taskId = $taskId;
    $this->chunkId = $chunkId;
    $this->time = $time;
    $this->error = $error;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['agentErrorId'] = $this->agentErrorId;
    $dict['agentId'] = $this->agentId;
    $dict['taskId'] = $this->taskId;
    $dict['chunkId'] = $this->chunkId;
    $dict['time'] = $this->time;
    $dict['error'] = $this->error;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['agentErrorId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "agentErrorId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['chunkId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "chunkId", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];
    $dict['error'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "error", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "agentErrorId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->agentErrorId;
  }

  public function getId(): ?int {
    return $this->agentErrorId;
  }

  public function setId($id): void {
    $this->agentErrorId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getTaskId(): ?int {
    return $this->taskId;
  }

  public function setTaskId(?int $taskId): void {
    $this->taskId = $taskId;
  }

  public function getChunkId(): ?int {
    return $this->chunkId;
  }

  public function setChunkId(?int $chunkId): void {
    $this->chunkId = $chunkId;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public function getError(): ?string {
    return $this->error;
  }

  public function setError(?string $error): void {
    $this->error = $error;
  }

  public const AGENT_ERROR_ID = "agentErrorId";
  public const AGENT_ID = "agentId";
  public const TASK_ID = "taskId";
  public const CHUNK_ID = "chunkId";
  public const TIME = "time";
  public const ERROR = "error";

  public const PERM_CREATE = "permAgentErrorCreate";
  public const PERM_READ = "permAgentErrorRead";
  public const PERM_UPDATE = "permAgentErrorUpdate";
  public const PERM_DELETE = "permAgentErrorDelete";
}
