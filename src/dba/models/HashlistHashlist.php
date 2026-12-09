<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class HashlistHashlist extends AbstractModel {
  private ?int $hashlistHashlistId;
  private ?int $parentHashlistId;
  private ?int $hashlistId;

  public function __construct(?int $hashlistHashlistId, ?int $parentHashlistId, ?int $hashlistId) {
    $this->hashlistHashlistId = $hashlistHashlistId;
    $this->parentHashlistId = $parentHashlistId;
    $this->hashlistId = $hashlistId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['hashlistHashlistId'] = $this->hashlistHashlistId;
    $dict['parentHashlistId'] = $this->parentHashlistId;
    $dict['hashlistId'] = $this->hashlistId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['hashlistHashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "hashlistHashlistId", "public" => false, "dba_mapping" => false];
    $dict['parentHashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "parentHashlistId", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "hashlistHashlistId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->hashlistHashlistId;
  }

  public function getId(): ?int {
    return $this->hashlistHashlistId;
  }

  public function setId($id): void {
    $this->hashlistHashlistId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getParentHashlistId(): ?int {
    return $this->parentHashlistId;
  }

  public function setParentHashlistId(?int $parentHashlistId): void {
    $this->parentHashlistId = $parentHashlistId;
  }

  public function getHashlistId(): ?int {
    return $this->hashlistId;
  }

  public function setHashlistId(?int $hashlistId): void {
    $this->hashlistId = $hashlistId;
  }

  public const HASHLIST_HASHLIST_ID = "hashlistHashlistId";
  public const PARENT_HASHLIST_ID = "parentHashlistId";
  public const HASHLIST_ID = "hashlistId";

  public const PERM_CREATE = "permHashlistHashlistCreate";
  public const PERM_READ = "permHashlistHashlistRead";
  public const PERM_UPDATE = "permHashlistHashlistUpdate";
  public const PERM_DELETE = "permHashlistHashlistDelete";
}
