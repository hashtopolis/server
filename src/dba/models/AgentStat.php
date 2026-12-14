<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AgentStat extends AbstractModel {
  private ?int $agentStatId;
  private ?int $agentId;
  private ?int $statType;
  private ?int $time;
  private ?string $value;

  public function __construct(?int $agentStatId, ?int $agentId, ?int $statType, ?int $time, ?string $value) {
    $this->agentStatId = $agentStatId;
    $this->agentId = $agentId;
    $this->statType = $statType;
    $this->time = $time;
    $this->value = $value;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['agentStatId'] = $this->agentStatId;
    $dict['agentId'] = $this->agentId;
    $dict['statType'] = $this->statType;
    $dict['time'] = $this->time;
    $dict['value'] = $this->value;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['agentStatId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "agentStatId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['statType'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [1 => "GPU temperature", 2 => "GPU utilization", 3 => "CPU utilization", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "statType", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];
    $dict['value'] = ['read_only' => true, "type" => "array", "subtype" => "int", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "value", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "agentStatId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->agentStatId;
  }

  public function getId(): ?int {
    return $this->agentStatId;
  }

  public function setId($id): void {
    $this->agentStatId = $id;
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

  public function getStatType(): ?int {
    return $this->statType;
  }

  public function setStatType(?int $statType): void {
    $this->statType = $statType;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public function getValue(): ?string {
    return $this->value;
  }

  public function setValue(?string $value): void {
    $this->value = $value;
  }

  public const AGENT_STAT_ID = "agentStatId";
  public const AGENT_ID = "agentId";
  public const STAT_TYPE = "statType";
  public const TIME = "time";
  public const VALUE = "value";

  public const PERM_CREATE = "permAgentStatCreate";
  public const PERM_READ = "permAgentStatRead";
  public const PERM_UPDATE = "permAgentStatUpdate";
  public const PERM_DELETE = "permAgentStatDelete";
}
