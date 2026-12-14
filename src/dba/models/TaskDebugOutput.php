<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class TaskDebugOutput extends AbstractModel {
  private ?int $taskDebugOutputId;
  private ?int $taskId;
  private ?string $output;

  public function __construct(?int $taskDebugOutputId, ?int $taskId, ?string $output) {
    $this->taskDebugOutputId = $taskDebugOutputId;
    $this->taskId = $taskId;
    $this->output = $output;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['taskDebugOutputId'] = $this->taskDebugOutputId;
    $dict['taskId'] = $this->taskId;
    $dict['output'] = $this->output;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['taskDebugOutputId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "taskDebugOutputId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];
    $dict['output'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "output", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "taskDebugOutputId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->taskDebugOutputId;
  }

  public function getId(): ?int {
    return $this->taskDebugOutputId;
  }

  public function setId($id): void {
    $this->taskDebugOutputId = $id;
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

  public function getOutput(): ?string {
    return $this->output;
  }

  public function setOutput(?string $output): void {
    $this->output = $output;
  }

  public const TASK_DEBUG_OUTPUT_ID = "taskDebugOutputId";
  public const TASK_ID = "taskId";
  public const OUTPUT = "output";

  public const PERM_CREATE = "permTaskDebugOutputCreate";
  public const PERM_READ = "permTaskDebugOutputRead";
  public const PERM_UPDATE = "permTaskDebugOutputUpdate";
  public const PERM_DELETE = "permTaskDebugOutputDelete";
}
