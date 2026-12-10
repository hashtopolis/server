<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class StoredValue extends AbstractModel {
  private ?string $storedValueId;
  private ?string $val;

  public function __construct(?string $storedValueId, ?string $val) {
    $this->storedValueId = $storedValueId;
    $this->val = $val;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['storedValueId'] = $this->storedValueId;
    $dict['val'] = $this->val;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['storedValueId'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "storedValueId", "public" => false, "dba_mapping" => false];
    $dict['val'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "val", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "storedValueId";
  }

  public function getPrimaryKeyValue(): ?string {
    return $this->storedValueId;
  }

  public function getId(): ?string {
    return $this->storedValueId;
  }

  public function setId($id): void {
    $this->storedValueId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getVal(): ?string {
    return $this->val;
  }

  public function setVal(?string $val): void {
    $this->val = $val;
  }

  public const STORED_VALUE_ID = "storedValueId";
  public const VAL = "val";

  public const PERM_CREATE = "permStoredValueCreate";
  public const PERM_READ = "permStoredValueRead";
  public const PERM_UPDATE = "permStoredValueUpdate";
  public const PERM_DELETE = "permStoredValueDelete";
}
