<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class ApiKey extends AbstractModel {
  private ?int $apiKeyId;
  private ?int $startValid;
  private ?int $endValid;
  private ?string $accessKey;
  private ?int $accessCount;
  private ?int $userId;
  private ?int $apiGroupId;

  public function __construct(?int $apiKeyId, ?int $startValid, ?int $endValid, ?string $accessKey, ?int $accessCount, ?int $userId, ?int $apiGroupId) {
    $this->apiKeyId = $apiKeyId;
    $this->startValid = $startValid;
    $this->endValid = $endValid;
    $this->accessKey = $accessKey;
    $this->accessCount = $accessCount;
    $this->userId = $userId;
    $this->apiGroupId = $apiGroupId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['apiKeyId'] = $this->apiKeyId;
    $dict['startValid'] = $this->startValid;
    $dict['endValid'] = $this->endValid;
    $dict['accessKey'] = $this->accessKey;
    $dict['accessCount'] = $this->accessCount;
    $dict['userId'] = $this->userId;
    $dict['apiGroupId'] = $this->apiGroupId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['apiKeyId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "apiKeyId", "public" => false, "dba_mapping" => false];
    $dict['startValid'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "startValid", "public" => false, "dba_mapping" => false];
    $dict['endValid'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "endValid", "public" => false, "dba_mapping" => false];
    $dict['accessKey'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "accessKey", "public" => false, "dba_mapping" => false];
    $dict['accessCount'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "accessCount", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['apiGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "apiGroupId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "apiKeyId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->apiKeyId;
  }

  public function getId(): ?int {
    return $this->apiKeyId;
  }

  public function setId($id): void {
    $this->apiKeyId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getStartValid(): ?int {
    return $this->startValid;
  }

  public function setStartValid(?int $startValid): void {
    $this->startValid = $startValid;
  }

  public function getEndValid(): ?int {
    return $this->endValid;
  }

  public function setEndValid(?int $endValid): void {
    $this->endValid = $endValid;
  }

  public function getAccessKey(): ?string {
    return $this->accessKey;
  }

  public function setAccessKey(?string $accessKey): void {
    $this->accessKey = $accessKey;
  }

  public function getAccessCount(): ?int {
    return $this->accessCount;
  }

  public function setAccessCount(?int $accessCount): void {
    $this->accessCount = $accessCount;
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getApiGroupId(): ?int {
    return $this->apiGroupId;
  }

  public function setApiGroupId(?int $apiGroupId): void {
    $this->apiGroupId = $apiGroupId;
  }

  public const API_KEY_ID = "apiKeyId";
  public const START_VALID = "startValid";
  public const END_VALID = "endValid";
  public const ACCESS_KEY = "accessKey";
  public const ACCESS_COUNT = "accessCount";
  public const USER_ID = "userId";
  public const API_GROUP_ID = "apiGroupId";

  public const PERM_CREATE = "permApiKeyCreate";
  public const PERM_READ = "permApiKeyRead";
  public const PERM_UPDATE = "permApiKeyUpdate";
  public const PERM_DELETE = "permApiKeyDelete";
}
