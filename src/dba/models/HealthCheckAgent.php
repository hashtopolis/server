<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class HealthCheckAgent extends AbstractModel {
  private ?int $healthCheckAgentId;
  private ?int $healthCheckId;
  private ?int $agentId;
  private ?int $status;
  private ?int $cracked;
  private ?int $numGpus;
  private ?int $start;
  private ?int $end;
  private ?string $errors;

  public function __construct(?int $healthCheckAgentId, ?int $healthCheckId, ?int $agentId, ?int $status, ?int $cracked, ?int $numGpus, ?int $start, ?int $end, ?string $errors) {
    $this->healthCheckAgentId = $healthCheckAgentId;
    $this->healthCheckId = $healthCheckId;
    $this->agentId = $agentId;
    $this->status = $status;
    $this->cracked = $cracked;
    $this->numGpus = $numGpus;
    $this->start = $start;
    $this->end = $end;
    $this->errors = $errors;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['healthCheckAgentId'] = $this->healthCheckAgentId;
    $dict['healthCheckId'] = $this->healthCheckId;
    $dict['agentId'] = $this->agentId;
    $dict['status'] = $this->status;
    $dict['cracked'] = $this->cracked;
    $dict['numGpus'] = $this->numGpus;
    $dict['start'] = $this->start;
    $dict['end'] = $this->end;
    $dict['errors'] = $this->errors;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['healthCheckAgentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "healthCheckAgentId", "public" => false, "dba_mapping" => false];
    $dict['healthCheckId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "healthCheckId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['status'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [-1 => "Failed", 0 => "Pending", 1 => "Completed", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "status", "public" => false, "dba_mapping" => false];
    $dict['cracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "cracked", "public" => false, "dba_mapping" => false];
    $dict['numGpus'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "numGpus", "public" => false, "dba_mapping" => false];
    $dict['start'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "start", "public" => false, "dba_mapping" => false];
    $dict['end'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "end", "public" => false, "dba_mapping" => true];
    $dict['errors'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "errors", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "healthCheckAgentId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->healthCheckAgentId;
  }

  public function getId(): ?int {
    return $this->healthCheckAgentId;
  }

  public function setId($id): void {
    $this->healthCheckAgentId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getHealthCheckId(): ?int {
    return $this->healthCheckId;
  }

  public function setHealthCheckId(?int $healthCheckId): void {
    $this->healthCheckId = $healthCheckId;
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getStatus(): ?int {
    return $this->status;
  }

  public function setStatus(?int $status): void {
    $this->status = $status;
  }

  public function getCracked(): ?int {
    return $this->cracked;
  }

  public function setCracked(?int $cracked): void {
    $this->cracked = $cracked;
  }

  public function getNumGpus(): ?int {
    return $this->numGpus;
  }

  public function setNumGpus(?int $numGpus): void {
    $this->numGpus = $numGpus;
  }

  public function getStart(): ?int {
    return $this->start;
  }

  public function setStart(?int $start): void {
    $this->start = $start;
  }

  public function getEnd(): ?int {
    return $this->end;
  }

  public function setEnd(?int $end): void {
    $this->end = $end;
  }

  public function getErrors(): ?string {
    return $this->errors;
  }

  public function setErrors(?string $errors): void {
    $this->errors = $errors;
  }

  public const HEALTH_CHECK_AGENT_ID = "healthCheckAgentId";
  public const HEALTH_CHECK_ID = "healthCheckId";
  public const AGENT_ID = "agentId";
  public const STATUS = "status";
  public const CRACKED = "cracked";
  public const NUM_GPUS = "numGpus";
  public const START = "start";
  public const END = "end";
  public const ERRORS = "errors";

  public const PERM_CREATE = "permHealthCheckAgentCreate";
  public const PERM_READ = "permHealthCheckAgentRead";
  public const PERM_UPDATE = "permHealthCheckAgentUpdate";
  public const PERM_DELETE = "permHealthCheckAgentDelete";
}
