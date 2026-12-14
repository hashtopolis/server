<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class JwtApiKey extends AbstractModel {
  private ?int $jwtApiKeyId;
  private ?int $startValid;
  private ?int $endValid;
  private ?int $userId;
  private ?string $tokenName;
  private ?int $isRevoked;

  public function __construct(?int $jwtApiKeyId, ?int $startValid, ?int $endValid, ?int $userId, ?string $tokenName, ?int $isRevoked) {
    $this->jwtApiKeyId = $jwtApiKeyId;
    $this->startValid = $startValid;
    $this->endValid = $endValid;
    $this->userId = $userId;
    $this->tokenName = $tokenName;
    $this->isRevoked = $isRevoked;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['jwtApiKeyId'] = $this->jwtApiKeyId;
    $dict['startValid'] = $this->startValid;
    $dict['endValid'] = $this->endValid;
    $dict['userId'] = $this->userId;
    $dict['tokenName'] = $this->tokenName;
    $dict['isRevoked'] = $this->isRevoked;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['jwtApiKeyId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "jwtApiKeyId", "public" => false, "dba_mapping" => false];
    $dict['startValid'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "startValid", "public" => false, "dba_mapping" => false];
    $dict['endValid'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "endValid", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['tokenName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "tokenName", "public" => false, "dba_mapping" => false];
    $dict['isRevoked'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isRevoked", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "jwtApiKeyId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->jwtApiKeyId;
  }

  public function getId(): ?int {
    return $this->jwtApiKeyId;
  }

  public function setId($id): void {
    $this->jwtApiKeyId = $id;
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

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getTokenName(): ?string {
    return $this->tokenName;
  }

  public function setTokenName(?string $tokenName): void {
    $this->tokenName = $tokenName;
  }

  public function getIsRevoked(): ?int {
    return $this->isRevoked;
  }

  public function setIsRevoked(?int $isRevoked): void {
    $this->isRevoked = $isRevoked;
  }

  public const JWT_API_KEY_ID = "jwtApiKeyId";
  public const START_VALID = "startValid";
  public const END_VALID = "endValid";
  public const USER_ID = "userId";
  public const TOKEN_NAME = "tokenName";
  public const IS_REVOKED = "isRevoked";

  public const PERM_CREATE = "permJwtApiKeyCreate";
  public const PERM_READ = "permJwtApiKeyRead";
  public const PERM_UPDATE = "permJwtApiKeyUpdate";
  public const PERM_DELETE = "permJwtApiKeyDelete";
}
