<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Config extends AbstractModel {
  private ?int $configId;
  private ?int $configSectionId;
  private ?string $item;
  private ?string $value;

  public function __construct(?int $configId, ?int $configSectionId, ?string $item, ?string $value) {
    $this->configId = $configId;
    $this->configSectionId = $configSectionId;
    $this->item = $item;
    $this->value = $value;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['configId'] = $this->configId;
    $dict['configSectionId'] = $this->configSectionId;
    $dict['item'] = $this->item;
    $dict['value'] = $this->value;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['configId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "configId", "public" => false, "dba_mapping" => false];
    $dict['configSectionId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "configSectionId", "public" => false, "dba_mapping" => false];
    $dict['item'] = ['read_only' => false, "type" => "str(128)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "item", "public" => false, "dba_mapping" => false];
    $dict['value'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "value", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "configId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->configId;
  }

  public function getId(): ?int {
    return $this->configId;
  }

  public function setId($id): void {
    $this->configId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getConfigSectionId(): ?int {
    return $this->configSectionId;
  }

  public function setConfigSectionId(?int $configSectionId): void {
    $this->configSectionId = $configSectionId;
  }

  public function getItem(): ?string {
    return $this->item;
  }

  public function setItem(?string $item): void {
    $this->item = $item;
  }

  public function getValue(): ?string {
    return $this->value;
  }

  public function setValue(?string $value): void {
    $this->value = $value;
  }

  public const CONFIG_ID = "configId";
  public const CONFIG_SECTION_ID = "configSectionId";
  public const ITEM = "item";
  public const VALUE = "value";

  public const PERM_CREATE = "permConfigCreate";
  public const PERM_READ = "permConfigRead";
  public const PERM_UPDATE = "permConfigUpdate";
  public const PERM_DELETE = "permConfigDelete";
}
