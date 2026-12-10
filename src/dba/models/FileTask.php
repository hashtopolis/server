<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class FileTask extends AbstractModel {
  private ?int $fileTaskId;
  private ?int $fileId;
  private ?int $taskId;

  public function __construct(?int $fileTaskId, ?int $fileId, ?int $taskId) {
    $this->fileTaskId = $fileTaskId;
    $this->fileId = $fileId;
    $this->taskId = $taskId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['fileTaskId'] = $this->fileTaskId;
    $dict['fileId'] = $this->fileId;
    $dict['taskId'] = $this->taskId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['fileTaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "fileTaskId", "public" => false, "dba_mapping" => false];
    $dict['fileId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "fileId", "public" => false, "dba_mapping" => false];
    $dict['taskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "taskId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "fileTaskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->fileTaskId;
  }

  public function getId(): ?int {
    return $this->fileTaskId;
  }

  public function setId($id): void {
    $this->fileTaskId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getFileId(): ?int {
    return $this->fileId;
  }

  public function setFileId(?int $fileId): void {
    $this->fileId = $fileId;
  }

  public function getTaskId(): ?int {
    return $this->taskId;
  }

  public function setTaskId(?int $taskId): void {
    $this->taskId = $taskId;
  }

  public const FILE_TASK_ID = "fileTaskId";
  public const FILE_ID = "fileId";
  public const TASK_ID = "taskId";

  public const PERM_CREATE = "permFileTaskCreate";
  public const PERM_READ = "permFileTaskRead";
  public const PERM_UPDATE = "permFileTaskUpdate";
  public const PERM_DELETE = "permFileTaskDelete";
}
