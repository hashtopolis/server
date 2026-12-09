<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class ApiGroup extends AbstractModel {
  private ?int $apiGroupId;
  private ?string $permissions;
  private ?string $name;

  public function __construct(?int $apiGroupId, ?string $permissions, ?string $name) {
    $this->apiGroupId = $apiGroupId;
    $this->permissions = $permissions;
    $this->name = $name;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['apiGroupId'] = $this->apiGroupId;
    $dict['permissions'] = $this->permissions;
    $dict['name'] = $this->name;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['apiGroupId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "apiGroupId", "public" => false, "dba_mapping" => false];
    $dict['permissions'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "permissions", "public" => false, "dba_mapping" => false];
    $dict['name'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "name", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "apiGroupId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->apiGroupId;
  }

  public function getId(): ?int {
    return $this->apiGroupId;
  }

  public function setId($id): void {
    $this->apiGroupId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getPermissions(): ?string {
    return $this->permissions;
  }

  public function setPermissions(?string $permissions): void {
    $this->permissions = $permissions;
  }

  public function getName(): ?string {
    return $this->name;
  }

  public function setName(?string $name): void {
    $this->name = $name;
  }

  public const API_GROUP_ID = "apiGroupId";
  public const PERMISSIONS = "permissions";
  public const NAME = "name";

  public const PERM_CREATE = "permApiGroupCreate";
  public const PERM_READ = "permApiGroupRead";
  public const PERM_UPDATE = "permApiGroupUpdate";
  public const PERM_DELETE = "permApiGroupDelete";
}
