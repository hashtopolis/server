<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Assignment extends AbstractModel {
  private ?int $assignmentId;
  private ?int $taskId;
  private ?int $agentId;
  private ?string $benchmark;

  public function __construct(?int $assignmentId, ?int $taskId, ?int $agentId, ?string $benchmark) {
    $this->assignmentId = $assignmentId;
    $this->taskId = $taskId;
    $this->agentId = $agentId;
    $this->benchmark = $benchmark;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['assignmentId'] = $this->assignmentId;
    $dict['taskId'] = $this->taskId;
    $dict['agentId'] = $this->agentId;
    $dict['benchmark'] = $this->benchmark;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['assignmentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "assignmentId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['benchmark'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "benchmark", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "assignmentId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->assignmentId;
  }

  public function getId(): ?int {
    return $this->assignmentId;
  }

  public function setId($id): void {
    $this->assignmentId = $id;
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

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getBenchmark(): ?string {
    return $this->benchmark;
  }

  public function setBenchmark(?string $benchmark): void {
    $this->benchmark = $benchmark;
  }

  public const ASSIGNMENT_ID = "assignmentId";
  public const TASK_ID = "taskId";
  public const AGENT_ID = "agentId";
  public const BENCHMARK = "benchmark";

  public const PERM_CREATE = "permAgentAssignmentCreate";
  public const PERM_READ = "permAgentAssignmentRead";
  public const PERM_UPDATE = "permAgentAssignmentUpdate";
  public const PERM_DELETE = "permAgentAssignmentDelete";
}
