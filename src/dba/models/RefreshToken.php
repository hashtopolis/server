<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class RefreshToken extends AbstractModel {
  private ?int $refreshTokenId;
  private ?int $userId;
  private ?string $tokenHash;
  private ?string $familyId;
  private ?int $issuedAt;
  private ?int $endValid;
  private ?int $usedAt;
  private ?int $isRevoked;

  public function __construct(?int $refreshTokenId, ?int $userId, ?string $tokenHash, ?string $familyId, ?int $issuedAt, ?int $endValid, ?int $usedAt, ?int $isRevoked) {
    $this->refreshTokenId = $refreshTokenId;
    $this->userId = $userId;
    $this->tokenHash = $tokenHash;
    $this->familyId = $familyId;
    $this->issuedAt = $issuedAt;
    $this->endValid = $endValid;
    $this->usedAt = $usedAt;
    $this->isRevoked = $isRevoked;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['refreshTokenId'] = $this->refreshTokenId;
    $dict['userId'] = $this->userId;
    $dict['tokenHash'] = $this->tokenHash;
    $dict['familyId'] = $this->familyId;
    $dict['issuedAt'] = $this->issuedAt;
    $dict['endValid'] = $this->endValid;
    $dict['usedAt'] = $this->usedAt;
    $dict['isRevoked'] = $this->isRevoked;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['refreshTokenId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "refreshTokenId", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['tokenHash'] = ['read_only' => true, "type" => "str(64)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => true, "alias" => "tokenHash", "public" => false, "dba_mapping" => false];
    $dict['familyId'] = ['read_only' => true, "type" => "str(32)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => true, "alias" => "familyId", "public" => false, "dba_mapping" => false];
    $dict['issuedAt'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "issuedAt", "public" => false, "dba_mapping" => false];
    $dict['endValid'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "endValid", "public" => false, "dba_mapping" => false];
    $dict['usedAt'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "usedAt", "public" => false, "dba_mapping" => false];
    $dict['isRevoked'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isRevoked", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "refreshTokenId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->refreshTokenId;
  }

  public function getId(): ?int {
    return $this->refreshTokenId;
  }

  public function setId($id): void {
    $this->refreshTokenId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getTokenHash(): ?string {
    return $this->tokenHash;
  }

  public function setTokenHash(?string $tokenHash): void {
    $this->tokenHash = $tokenHash;
  }

  public function getFamilyId(): ?string {
    return $this->familyId;
  }

  public function setFamilyId(?string $familyId): void {
    $this->familyId = $familyId;
  }

  public function getIssuedAt(): ?int {
    return $this->issuedAt;
  }

  public function setIssuedAt(?int $issuedAt): void {
    $this->issuedAt = $issuedAt;
  }

  public function getEndValid(): ?int {
    return $this->endValid;
  }

  public function setEndValid(?int $endValid): void {
    $this->endValid = $endValid;
  }

  public function getUsedAt(): ?int {
    return $this->usedAt;
  }

  public function setUsedAt(?int $usedAt): void {
    $this->usedAt = $usedAt;
  }

  public function getIsRevoked(): ?int {
    return $this->isRevoked;
  }

  public function setIsRevoked(?int $isRevoked): void {
    $this->isRevoked = $isRevoked;
  }

  public const REFRESH_TOKEN_ID = "refreshTokenId";
  public const USER_ID = "userId";
  public const TOKEN_HASH = "tokenHash";
  public const FAMILY_ID = "familyId";
  public const ISSUED_AT = "issuedAt";
  public const END_VALID = "endValid";
  public const USED_AT = "usedAt";
  public const IS_REVOKED = "isRevoked";

  public const PERM_CREATE = "permRefreshTokenCreate";
  public const PERM_READ = "permRefreshTokenRead";
  public const PERM_UPDATE = "permRefreshTokenUpdate";
  public const PERM_DELETE = "permRefreshTokenDelete";
}
