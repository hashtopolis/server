<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class FileDelete extends AbstractModel {
  private ?int $fileDeleteId;
  private ?string $filename;
  private ?int $time;

  public function __construct(?int $fileDeleteId, ?string $filename, ?int $time) {
    $this->fileDeleteId = $fileDeleteId;
    $this->filename = $filename;
    $this->time = $time;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['fileDeleteId'] = $this->fileDeleteId;
    $dict['filename'] = $this->filename;
    $dict['time'] = $this->time;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['fileDeleteId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "fileDeleteId", "public" => false, "dba_mapping" => false];
    $dict['filename'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "filename", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "fileDeleteId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->fileDeleteId;
  }

  public function getId(): ?int {
    return $this->fileDeleteId;
  }

  public function setId($id): void {
    $this->fileDeleteId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getFilename(): ?string {
    return $this->filename;
  }

  public function setFilename(?string $filename): void {
    $this->filename = $filename;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public const FILE_DELETE_ID = "fileDeleteId";
  public const FILENAME = "filename";
  public const TIME = "time";

  public const PERM_CREATE = "permFileDeleteCreate";
  public const PERM_READ = "permFileDeleteRead";
  public const PERM_UPDATE = "permFileDeleteUpdate";
  public const PERM_DELETE = "permFileDeleteDelete";
}
