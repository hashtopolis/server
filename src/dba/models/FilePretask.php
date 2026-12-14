<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class FilePretask extends AbstractModel {
  private ?int $filePretaskId;
  private ?int $fileId;
  private ?int $pretaskId;

  public function __construct(?int $filePretaskId, ?int $fileId, ?int $pretaskId) {
    $this->filePretaskId = $filePretaskId;
    $this->fileId = $fileId;
    $this->pretaskId = $pretaskId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['filePretaskId'] = $this->filePretaskId;
    $dict['fileId'] = $this->fileId;
    $dict['pretaskId'] = $this->pretaskId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['filePretaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "filePretaskId", "public" => false, "dba_mapping" => false];
    $dict['fileId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "fileId", "public" => false, "dba_mapping" => false];
    $dict['pretaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "pretaskId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "filePretaskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->filePretaskId;
  }

  public function getId(): ?int {
    return $this->filePretaskId;
  }

  public function setId($id): void {
    $this->filePretaskId = $id;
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

  public function getPretaskId(): ?int {
    return $this->pretaskId;
  }

  public function setPretaskId(?int $pretaskId): void {
    $this->pretaskId = $pretaskId;
  }

  public const FILE_PRETASK_ID = "filePretaskId";
  public const FILE_ID = "fileId";
  public const PRETASK_ID = "pretaskId";

  public const PERM_CREATE = "permFilePretaskCreate";
  public const PERM_READ = "permFilePretaskRead";
  public const PERM_UPDATE = "permFilePretaskUpdate";
  public const PERM_DELETE = "permFilePretaskDelete";
}
