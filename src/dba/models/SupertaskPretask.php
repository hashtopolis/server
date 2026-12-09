<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class SupertaskPretask extends AbstractModel {
  private ?int $supertaskPretaskId;
  private ?int $supertaskId;
  private ?int $pretaskId;
  private ?int $priority;

  public function __construct(?int $supertaskPretaskId, ?int $supertaskId, ?int $pretaskId, ?int $priority) {
    $this->supertaskPretaskId = $supertaskPretaskId;
    $this->supertaskId = $supertaskId;
    $this->pretaskId = $pretaskId;
    $this->priority = $priority;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['supertaskPretaskId'] = $this->supertaskPretaskId;
    $dict['supertaskId'] = $this->supertaskId;
    $dict['pretaskId'] = $this->pretaskId;
    $dict['priority'] = $this->priority;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['supertaskPretaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "supertaskPretaskId", "public" => false, "dba_mapping" => false];
    $dict['supertaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "supertaskId", "public" => false, "dba_mapping" => false];
    $dict['pretaskId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "pretaskId", "public" => false, "dba_mapping" => false];
    $dict['priority'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "priority", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "supertaskPretaskId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->supertaskPretaskId;
  }

  public function getId(): ?int {
    return $this->supertaskPretaskId;
  }

  public function setId($id): void {
    $this->supertaskPretaskId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getSupertaskId(): ?int {
    return $this->supertaskId;
  }

  public function setSupertaskId(?int $supertaskId): void {
    $this->supertaskId = $supertaskId;
  }

  public function getPretaskId(): ?int {
    return $this->pretaskId;
  }

  public function setPretaskId(?int $pretaskId): void {
    $this->pretaskId = $pretaskId;
  }

  public function getPriority(): ?int {
    return $this->priority;
  }

  public function setPriority(?int $priority): void {
    $this->priority = $priority;
  }

  public const SUPERTASK_PRETASK_ID = "supertaskPretaskId";
  public const SUPERTASK_ID = "supertaskId";
  public const PRETASK_ID = "pretaskId";
  public const PRIORITY = "priority";

  public const PERM_CREATE = "permSupertaskPretaskCreate";
  public const PERM_READ = "permSupertaskPretaskRead";
  public const PERM_UPDATE = "permSupertaskPretaskUpdate";
  public const PERM_DELETE = "permSupertaskPretaskDelete";
}
