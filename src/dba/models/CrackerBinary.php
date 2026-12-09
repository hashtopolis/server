<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class CrackerBinary extends AbstractModel {
  private ?int $crackerBinaryId;
  private ?int $crackerBinaryTypeId;
  private ?string $version;
  private ?string $downloadUrl;
  private ?string $binaryName;
  private ?string $filename;
  private ?int $accessGroupId;

  public function __construct(?int $crackerBinaryId, ?int $crackerBinaryTypeId, ?string $version, ?string $downloadUrl, ?string $binaryName, ?string $filename, ?int $accessGroupId) {
    $this->crackerBinaryId = $crackerBinaryId;
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
    $this->version = $version;
    $this->downloadUrl = $downloadUrl;
    $this->binaryName = $binaryName;
    $this->filename = $filename;
    $this->accessGroupId = $accessGroupId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['crackerBinaryId'] = $this->crackerBinaryId;
    $dict['crackerBinaryTypeId'] = $this->crackerBinaryTypeId;
    $dict['version'] = $this->version;
    $dict['downloadUrl'] = $this->downloadUrl;
    $dict['binaryName'] = $this->binaryName;
    $dict['filename'] = $this->filename;
    $dict['accessGroupId'] = $this->accessGroupId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['crackerBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "crackerBinaryId", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryTypeId", "public" => false, "dba_mapping" => false];
    $dict['version'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "version", "public" => false, "dba_mapping" => false];
    $dict['downloadUrl'] = ['read_only' => false, "type" => "str(255)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "downloadUrl", "public" => false, "dba_mapping" => false];
    $dict['binaryName'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "binaryName", "public" => false, "dba_mapping" => false];
    $dict['filename'] = ['read_only' => true, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "filename", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "crackerBinaryId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->crackerBinaryId;
  }

  public function getId(): ?int {
    return $this->crackerBinaryId;
  }

  public function setId($id): void {
    $this->crackerBinaryId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getCrackerBinaryTypeId(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function setCrackerBinaryTypeId(?int $crackerBinaryTypeId): void {
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public function getVersion(): ?string {
    return $this->version;
  }

  public function setVersion(?string $version): void {
    $this->version = $version;
  }

  public function getDownloadUrl(): ?string {
    return $this->downloadUrl;
  }

  public function setDownloadUrl(?string $downloadUrl): void {
    $this->downloadUrl = $downloadUrl;
  }

  public function getBinaryName(): ?string {
    return $this->binaryName;
  }

  public function setBinaryName(?string $binaryName): void {
    $this->binaryName = $binaryName;
  }

  public function getFilename(): ?string {
    return $this->filename;
  }

  public function setFilename(?string $filename): void {
    $this->filename = $filename;
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public const CRACKER_BINARY_ID = "crackerBinaryId";
  public const CRACKER_BINARY_TYPE_ID = "crackerBinaryTypeId";
  public const VERSION = "version";
  public const DOWNLOAD_URL = "downloadUrl";
  public const BINARY_NAME = "binaryName";
  public const FILENAME = "filename";
  public const ACCESS_GROUP_ID = "accessGroupId";

  public const PERM_CREATE = "permCrackerBinaryCreate";
  public const PERM_READ = "permCrackerBinaryRead";
  public const PERM_UPDATE = "permCrackerBinaryUpdate";
  public const PERM_DELETE = "permCrackerBinaryDelete";
}
