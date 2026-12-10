<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AccessGroup extends AbstractModel {
  private ?int $accessGroupId;
  private ?string $groupName;

  public function __construct(?int $accessGroupId, ?string $groupName) {
    $this->accessGroupId = $accessGroupId;
    $this->groupName = $groupName;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['groupName'] = $this->groupName;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['accessGroupId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['groupName'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "groupName", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "accessGroupId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->accessGroupId;
  }

  public function getId(): ?int {
    return $this->accessGroupId;
  }

  public function setId($id): void {
    $this->accessGroupId = $id;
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

  public const ACCESS_GROUP_ID = "accessGroupId";
  public const GROUP_NAME = "groupName";

  public const PERM_CREATE = "permAccessGroupCreate";
  public const PERM_READ = "permAccessGroupRead";
  public const PERM_UPDATE = "permAccessGroupUpdate";
  public const PERM_DELETE = "permAccessGroupDelete";
}
