<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AccessGroupUser extends AbstractModel {
  private ?int $accessGroupUserId;
  private ?int $accessGroupId;
  private ?int $userId;

  public function __construct(?int $accessGroupUserId, ?int $accessGroupId, ?int $userId) {
    $this->accessGroupUserId = $accessGroupUserId;
    $this->accessGroupId = $accessGroupId;
    $this->userId = $userId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['accessGroupUserId'] = $this->accessGroupUserId;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['userId'] = $this->userId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['accessGroupUserId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "accessGroupUserId", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "accessGroupUserId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->accessGroupUserId;
  }

  public function getId(): ?int {
    return $this->accessGroupUserId;
  }

  public function setId($id): void {
    $this->accessGroupUserId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public const ACCESS_GROUP_USER_ID = "accessGroupUserId";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const USER_ID = "userId";

  public const PERM_CREATE = "permAccessGroupUserCreate";
  public const PERM_READ = "permAccessGroupUserRead";
  public const PERM_UPDATE = "permAccessGroupUserUpdate";
  public const PERM_DELETE = "permAccessGroupUserDelete";
}
