<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class User extends AbstractModel {
  private ?int $userId;
  private ?string $username;
  private ?string $email;
  private ?string $passwordHash;
  private ?string $passwordSalt;
  private ?int $isValid;
  private ?int $isComputedPassword;
  private ?int $lastLoginDate;
  private ?int $registeredSince;
  private ?int $sessionLifetime;
  private ?int $rightGroupId;

  public function __construct(?int $userId, ?string $username, ?string $email, ?string $passwordHash, ?string $passwordSalt, ?int $isValid, ?int $isComputedPassword, ?int $lastLoginDate, ?int $registeredSince, ?int $sessionLifetime, ?int $rightGroupId) {
    $this->userId = $userId;
    $this->username = $username;
    $this->email = $email;
    $this->passwordHash = $passwordHash;
    $this->passwordSalt = $passwordSalt;
    $this->isValid = $isValid;
    $this->isComputedPassword = $isComputedPassword;
    $this->lastLoginDate = $lastLoginDate;
    $this->registeredSince = $registeredSince;
    $this->sessionLifetime = $sessionLifetime;
    $this->rightGroupId = $rightGroupId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['userId'] = $this->userId;
    $dict['username'] = $this->username;
    $dict['email'] = $this->email;
    $dict['passwordHash'] = $this->passwordHash;
    $dict['passwordSalt'] = $this->passwordSalt;
    $dict['isValid'] = $this->isValid;
    $dict['isComputedPassword'] = $this->isComputedPassword;
    $dict['lastLoginDate'] = $this->lastLoginDate;
    $dict['registeredSince'] = $this->registeredSince;
    $dict['sessionLifetime'] = $this->sessionLifetime;
    $dict['rightGroupId'] = $this->rightGroupId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "userId", "public" => true, "dba_mapping" => false];
    $dict['username'] = ['read_only' => true, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "name", "public" => true, "dba_mapping" => false];
    $dict['email'] = ['read_only' => false, "type" => "str(150)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "email", "public" => false, "dba_mapping" => false];
    $dict['passwordHash'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => true, "alias" => "passwordHash", "public" => false, "dba_mapping" => false];
    $dict['passwordSalt'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => true, "alias" => "passwordSalt", "public" => false, "dba_mapping" => false];
    $dict['isValid'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isValid", "public" => false, "dba_mapping" => false];
    $dict['isComputedPassword'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "isComputedPassword", "public" => false, "dba_mapping" => false];
    $dict['lastLoginDate'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lastLoginDate", "public" => false, "dba_mapping" => false];
    $dict['registeredSince'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "registeredSince", "public" => false, "dba_mapping" => false];
    $dict['sessionLifetime'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "sessionLifetime", "public" => false, "dba_mapping" => false];
    $dict['rightGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "globalPermissionGroupId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "userId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->userId;
  }

  public function getId(): ?int {
    return $this->userId;
  }

  public function setId($id): void {
    $this->userId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getUsername(): ?string {
    return $this->username;
  }

  public function setUsername(?string $username): void {
    $this->username = $username;
  }

  public function getEmail(): ?string {
    return $this->email;
  }

  public function setEmail(?string $email): void {
    $this->email = $email;
  }

  public function getPasswordHash(): ?string {
    return $this->passwordHash;
  }

  public function setPasswordHash(?string $passwordHash): void {
    $this->passwordHash = $passwordHash;
  }

  public function getPasswordSalt(): ?string {
    return $this->passwordSalt;
  }

  public function setPasswordSalt(?string $passwordSalt): void {
    $this->passwordSalt = $passwordSalt;
  }

  public function getIsValid(): ?int {
    return $this->isValid;
  }

  public function setIsValid(?int $isValid): void {
    $this->isValid = $isValid;
  }

  public function getIsComputedPassword(): ?int {
    return $this->isComputedPassword;
  }

  public function setIsComputedPassword(?int $isComputedPassword): void {
    $this->isComputedPassword = $isComputedPassword;
  }

  public function getLastLoginDate(): ?int {
    return $this->lastLoginDate;
  }

  public function setLastLoginDate(?int $lastLoginDate): void {
    $this->lastLoginDate = $lastLoginDate;
  }

  public function getRegisteredSince(): ?int {
    return $this->registeredSince;
  }

  public function setRegisteredSince(?int $registeredSince): void {
    $this->registeredSince = $registeredSince;
  }

  public function getSessionLifetime(): ?int {
    return $this->sessionLifetime;
  }

  public function setSessionLifetime(?int $sessionLifetime): void {
    $this->sessionLifetime = $sessionLifetime;
  }

  public function getRightGroupId(): ?int {
    return $this->rightGroupId;
  }

  public function setRightGroupId(?int $rightGroupId): void {
    $this->rightGroupId = $rightGroupId;
  }

  public const USER_ID = "userId";
  public const USERNAME = "username";
  public const EMAIL = "email";
  public const PASSWORD_HASH = "passwordHash";
  public const PASSWORD_SALT = "passwordSalt";
  public const IS_VALID = "isValid";
  public const IS_COMPUTED_PASSWORD = "isComputedPassword";
  public const LAST_LOGIN_DATE = "lastLoginDate";
  public const REGISTERED_SINCE = "registeredSince";
  public const SESSION_LIFETIME = "sessionLifetime";
  public const RIGHT_GROUP_ID = "rightGroupId";

  public const PERM_CREATE = "permUserCreate";
  public const PERM_READ = "permUserRead";
  public const PERM_UPDATE = "permUserUpdate";
  public const PERM_DELETE = "permUserDelete";
}
