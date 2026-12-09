<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Supertask extends AbstractModel {
  private ?int $supertaskId;
  private ?string $supertaskName;
  private ?int $crackerBinaryTypeId;

  public function __construct(?int $supertaskId, ?string $supertaskName, ?int $crackerBinaryTypeId) {
    $this->supertaskId = $supertaskId;
    $this->supertaskName = $supertaskName;
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['supertaskId'] = $this->supertaskId;
    $dict['supertaskName'] = $this->supertaskName;
    $dict['crackerBinaryTypeId'] = $this->crackerBinaryTypeId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['supertaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "supertaskId", "public" => false, "dba_mapping" => false];
    $dict['supertaskName'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "supertaskName", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryTypeId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "supertaskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->supertaskId;
  }

  public function getId(): ?int {
    return $this->supertaskId;
  }

  public function setId($id): void {
    $this->supertaskId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getSupertaskName(): ?string {
    return $this->supertaskName;
  }

  public function setSupertaskName(?string $supertaskName): void {
    $this->supertaskName = $supertaskName;
  }

  public function getCrackerBinaryTypeId(): ?int {
    return $this->crackerBinaryTypeId;
  }

  public function setCrackerBinaryTypeId(?int $crackerBinaryTypeId): void {
    $this->crackerBinaryTypeId = $crackerBinaryTypeId;
  }

  public const SUPERTASK_ID = "supertaskId";
  public const SUPERTASK_NAME = "supertaskName";
  public const CRACKER_BINARY_TYPE_ID = "crackerBinaryTypeId";

  public const PERM_CREATE = "permSupertaskCreate";
  public const PERM_READ = "permSupertaskRead";
  public const PERM_UPDATE = "permSupertaskUpdate";
  public const PERM_DELETE = "permSupertaskDelete";
}
