<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class CrackerBinaryType extends AbstractModel {
  private ?int $crackerBinaryTypeId;
  private ?string $typeName;
  private ?int $isChunkingAvailable;

  public function __construct(?int $crackerBinaryTypeId, ?string $typeName, ?int $isChunkingAvailable) {
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
    $this->typeName = $typeName;
    $this->isChunkingAvailable = $isChunkingAvailable;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['crackerBinaryTypeId'] = $this->crackerBinaryTypeId;
    $dict['typeName'] = $this->typeName;
    $dict['isChunkingAvailable'] = $this->isChunkingAvailable;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['crackerBinaryTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "crackerBinaryTypeId", "public" => false, "dba_mapping" => false];
    $dict['typeName'] = ['read_only' => false, "type" => "str(30)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "typeName", "public" => false, "dba_mapping" => false];
    $dict['isChunkingAvailable'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "isChunkingAvailable", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "crackerBinaryTypeId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function getId(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function setId($id): void {
    $this->crackerBinaryTypeId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTypeName(): ?string {
    return $this->typeName;
  }

  public function setTypeName(?string $typeName): void {
    $this->typeName = $typeName;
  }

  public function getIsChunkingAvailable(): ?int {
    return $this->isChunkingAvailable;
  }

  public function setIsChunkingAvailable(?int $isChunkingAvailable): void {
    $this->isChunkingAvailable = $isChunkingAvailable;
  }

  public const CRACKER_BINARY_TYPE_ID = "crackerBinaryTypeId";
  public const TYPE_NAME = "typeName";
  public const IS_CHUNKING_AVAILABLE = "isChunkingAvailable";

  public const PERM_CREATE = "permCrackerBinaryTypeCreate";
  public const PERM_READ = "permCrackerBinaryTypeRead";
  public const PERM_UPDATE = "permCrackerBinaryTypeUpdate";
  public const PERM_DELETE = "permCrackerBinaryTypeDelete";
}
