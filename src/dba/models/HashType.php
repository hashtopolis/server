<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class HashType extends AbstractModel {
  private ?int $hashTypeId;
  private ?string $description;
  private ?int $isSalted;
  private ?int $isSlowHash;

  public function __construct(?int $hashTypeId, ?string $description, ?int $isSalted, ?int $isSlowHash) {
    $this->hashTypeId = $hashTypeId;
    $this->description = $description;
    $this->isSalted = $isSalted;
    $this->isSlowHash = $isSlowHash;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['hashTypeId'] = $this->hashTypeId;
    $dict['description'] = $this->description;
    $dict['isSalted'] = $this->isSalted;
    $dict['isSlowHash'] = $this->isSlowHash;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['hashTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => false, "private" => false, "alias" => "hashTypeId", "public" => false, "dba_mapping" => false];
    $dict['description'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "description", "public" => false, "dba_mapping" => false];
    $dict['isSalted'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSalted", "public" => false, "dba_mapping" => false];
    $dict['isSlowHash'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSlowHash", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "hashTypeId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->hashTypeId;
  }

  public function getId(): ?int {
    return $this->hashTypeId;
  }

  public function setId($id): void {
    $this->hashTypeId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getDescription(): ?string {
    return $this->description;
  }

  public function setDescription(?string $description): void {
    $this->description = $description;
  }

  public function getIsSalted(): ?int {
    return $this->isSalted;
  }

  public function setIsSalted(?int $isSalted): void {
    $this->isSalted = $isSalted;
  }

  public function getIsSlowHash(): ?int {
    return $this->isSlowHash;
  }

  public function setIsSlowHash(?int $isSlowHash): void {
    $this->isSlowHash = $isSlowHash;
  }

  public const HASH_TYPE_ID = "hashTypeId";
  public const DESCRIPTION = "description";
  public const IS_SALTED = "isSalted";
  public const IS_SLOW_HASH = "isSlowHash";

  public const PERM_CREATE = "permHashTypeCreate";
  public const PERM_READ = "permHashTypeRead";
  public const PERM_UPDATE = "permHashTypeUpdate";
  public const PERM_DELETE = "permHashTypeDelete";
}
