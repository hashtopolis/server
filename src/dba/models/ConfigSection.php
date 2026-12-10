<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class ConfigSection extends AbstractModel {
  private ?int $configSectionId;
  private ?string $sectionName;

  public function __construct(?int $configSectionId, ?string $sectionName) {
    $this->configSectionId = $configSectionId;
    $this->sectionName = $sectionName;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['configSectionId'] = $this->configSectionId;
    $dict['sectionName'] = $this->sectionName;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['configSectionId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "configSectionId", "public" => false, "dba_mapping" => false];
    $dict['sectionName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "sectionName", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "configSectionId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->configSectionId;
  }

  public function getId(): ?int {
    return $this->configSectionId;
  }

  public function setId($id): void {
    $this->configSectionId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getSectionName(): ?string {
    return $this->sectionName;
  }

  public function setSectionName(?string $sectionName): void {
    $this->sectionName = $sectionName;
  }

  public const CONFIG_SECTION_ID = "configSectionId";
  public const SECTION_NAME = "sectionName";

  public const PERM_CREATE = "permConfigSectionCreate";
  public const PERM_READ = "permConfigSectionRead";
  public const PERM_UPDATE = "permConfigSectionUpdate";
  public const PERM_DELETE = "permConfigSectionDelete";
}
