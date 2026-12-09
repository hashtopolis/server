<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class CrackerBinaryHashtype extends AbstractModel {
  private ?int $crackerBinaryHashtypeId;
  private ?int $crackerBinaryId;
  private ?int $hashTypeId;

  public function __construct(?int $crackerBinaryHashtypeId, ?int $crackerBinaryId, ?int $hashTypeId) {
    $this->crackerBinaryHashtypeId = $crackerBinaryHashtypeId;
    $this->crackerBinaryId = $crackerBinaryId;
    $this->hashTypeId = $hashTypeId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['crackerBinaryHashtypeId'] = $this->crackerBinaryHashtypeId;
    $dict['crackerBinaryId'] = $this->crackerBinaryId;
    $dict['hashTypeId'] = $this->hashTypeId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['crackerBinaryHashtypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "crackerBinaryHashtypeId", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryId", "public" => false, "dba_mapping" => false];
    $dict['hashTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashTypeId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "crackerBinaryHashtypeId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->crackerBinaryHashtypeId;
  }

  public function getId(): ?int {
    return $this->crackerBinaryHashtypeId;
  }

  public function setId($id): void {
    $this->crackerBinaryHashtypeId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getCrackerBinaryId(): ?int {
    return $this->crackerBinaryId;
  }

  public function setCrackerBinaryId(?int $crackerBinaryId): void {
    $this->crackerBinaryId = $crackerBinaryId;
  }

  public function getHashTypeId(): ?int {
    return $this->hashTypeId;
  }

  public function setHashTypeId(?int $hashTypeId): void {
    $this->hashTypeId = $hashTypeId;
  }

  public const CRACKER_BINARY_HASHTYPE_ID = "crackerBinaryHashtypeId";
  public const CRACKER_BINARY_ID = "crackerBinaryId";
  public const HASH_TYPE_ID = "hashTypeId";

  public const PERM_CREATE = "permCrackerBinaryHashtypeCreate";
  public const PERM_READ = "permCrackerBinaryHashtypeRead";
  public const PERM_UPDATE = "permCrackerBinaryHashtypeUpdate";
  public const PERM_DELETE = "permCrackerBinaryHashtypeDelete";
}
