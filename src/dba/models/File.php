<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class File extends AbstractModel {
  private ?int $fileId;
  private ?string $filename;
  private ?int $size;
  private ?int $isSecret;
  private ?int $fileType;
  private ?int $accessGroupId;
  private ?int $lineCount;
  private ?string $checksum;

  public function __construct(?int $fileId, ?string $filename, ?int $size, ?int $isSecret, ?int $fileType, ?int $accessGroupId, ?int $lineCount, ?string $checksum) {
    $this->fileId = $fileId;
    $this->filename = $filename;
    $this->size = $size;
    $this->isSecret = $isSecret;
    $this->fileType = $fileType;
    $this->accessGroupId = $accessGroupId;
    $this->lineCount = $lineCount;
    $this->checksum = $checksum;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['fileId'] = $this->fileId;
    $dict['filename'] = $this->filename;
    $dict['size'] = $this->size;
    $dict['isSecret'] = $this->isSecret;
    $dict['fileType'] = $this->fileType;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['lineCount'] = $this->lineCount;
    $dict['checksum'] = $this->checksum;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['fileId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "fileId", "public" => false, "dba_mapping" => false];
    $dict['filename'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "filename", "public" => false, "dba_mapping" => false];
    $dict['size'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "size", "public" => false, "dba_mapping" => false];
    $dict['isSecret'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSecret", "public" => false, "dba_mapping" => false];
    $dict['fileType'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => [0 => "Wordlist", 1 => "Rule", 2 => "Other", 100 => "Temporary", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "fileType", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['lineCount'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lineCount", "public" => false, "dba_mapping" => false];
    $dict['checksum'] = ['read_only' => true, "type" => "str(64)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "checksum", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "fileId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->fileId;
  }

  public function getId(): ?int {
    return $this->fileId;
  }

  public function setId($id): void {
    $this->fileId = $id;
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

  public function getSize(): ?int {
    return $this->size;
  }

  public function setSize(?int $size): void {
    $this->size = $size;
  }

  public function getIsSecret(): ?int {
    return $this->isSecret;
  }

  public function setIsSecret(?int $isSecret): void {
    $this->isSecret = $isSecret;
  }

  public function getFileType(): ?int {
    return $this->fileType;
  }

  public function setFileType(?int $fileType): void {
    $this->fileType = $fileType;
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public function getLineCount(): ?int {
    return $this->lineCount;
  }

  public function setLineCount(?int $lineCount): void {
    $this->lineCount = $lineCount;
  }

  public function getChecksum(): ?string {
    return $this->checksum;
  }

  public function setChecksum(?string $checksum): void {
    $this->checksum = $checksum;
  }

  public const FILE_ID = "fileId";
  public const FILENAME = "filename";
  public const SIZE = "size";
  public const IS_SECRET = "isSecret";
  public const FILE_TYPE = "fileType";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const LINE_COUNT = "lineCount";
  public const CHECKSUM = "checksum";

  public const PERM_CREATE = "permFileCreate";
  public const PERM_READ = "permFileRead";
  public const PERM_UPDATE = "permFileUpdate";
  public const PERM_DELETE = "permFileDelete";
}
