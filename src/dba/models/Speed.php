<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Speed extends AbstractModel {
  private ?int $speedId;
  private ?int $agentId;
  private ?int $taskId;
  private ?int $speed;
  private ?int $time;

  public function __construct(?int $speedId, ?int $agentId, ?int $taskId, ?int $speed, ?int $time) {
    $this->speedId = $speedId;
    $this->agentId = $agentId;
    $this->taskId = $taskId;
    $this->speed = $speed;
    $this->time = $time;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['speedId'] = $this->speedId;
    $dict['agentId'] = $this->agentId;
    $dict['taskId'] = $this->taskId;
    $dict['speed'] = $this->speed;
    $dict['time'] = $this->time;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['speedId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "speedId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['speed'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "speed", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "speedId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->speedId;
  }

  public function getId(): ?int {
    return $this->speedId;
  }

  public function setId($id): void {
    $this->speedId = $id;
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

  public function getSpeed(): ?int {
    return $this->speed;
  }

  public function setSpeed(?int $speed): void {
    $this->speed = $speed;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public const SPEED_ID = "speedId";
  public const AGENT_ID = "agentId";
  public const TASK_ID = "taskId";
  public const SPEED = "speed";
  public const TIME = "time";

  public const PERM_CREATE = "permSpeedCreate";
  public const PERM_READ = "permSpeedRead";
  public const PERM_UPDATE = "permSpeedUpdate";
  public const PERM_DELETE = "permSpeedDelete";
}
