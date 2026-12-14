<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class RightGroup extends AbstractModel {
  private ?int $rightGroupId;
  private ?string $groupName;
  private ?string $permissions;

  public function __construct(?int $rightGroupId, ?string $groupName, ?string $permissions) {
    $this->rightGroupId = $rightGroupId;
    $this->groupName = $groupName;
    $this->permissions = $permissions;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['rightGroupId'] = $this->rightGroupId;
    $dict['groupName'] = $this->groupName;
    $dict['permissions'] = $this->permissions;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['rightGroupId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "rightGroupId", "public" => false, "dba_mapping" => false];
    $dict['groupName'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "name", "public" => false, "dba_mapping" => false];
    $dict['permissions'] = ['read_only' => false, "type" => "dict", "subtype" => "bool", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "permissions", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "rightGroupId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->rightGroupId;
  }

  public function getId(): ?int {
    return $this->rightGroupId;
  }

  public function setId($id): void {
    $this->rightGroupId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getGroupName(): ?string {
    return $this->groupName;
  }

  public function setGroupName(?string $groupName): void {
    $this->groupName = $groupName;
  }

  public function getPermissions(): ?string {
    return $this->permissions;
  }

  public function setPermissions(?string $permissions): void {
    $this->permissions = $permissions;
  }

  public const RIGHT_GROUP_ID = "rightGroupId";
  public const GROUP_NAME = "groupName";
  public const PERMISSIONS = "permissions";

  public const PERM_CREATE = "permRightGroupCreate";
  public const PERM_READ = "permRightGroupRead";
  public const PERM_UPDATE = "permRightGroupUpdate";
  public const PERM_DELETE = "permRightGroupDelete";
}
