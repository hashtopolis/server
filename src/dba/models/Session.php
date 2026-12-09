<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Session extends AbstractModel {
  private ?int $sessionId;
  private ?int $userId;
  private ?int $sessionStartDate;
  private ?int $lastActionDate;
  private ?int $isOpen;
  private ?int $sessionLifetime;
  private ?string $sessionKey;

  public function __construct(?int $sessionId, ?int $userId, ?int $sessionStartDate, ?int $lastActionDate, ?int $isOpen, ?int $sessionLifetime, ?string $sessionKey) {
    $this->sessionId = $sessionId;
    $this->userId = $userId;
    $this->sessionStartDate = $sessionStartDate;
    $this->lastActionDate = $lastActionDate;
    $this->isOpen = $isOpen;
    $this->sessionLifetime = $sessionLifetime;
    $this->sessionKey = $sessionKey;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['sessionId'] = $this->sessionId;
    $dict['userId'] = $this->userId;
    $dict['sessionStartDate'] = $this->sessionStartDate;
    $dict['lastActionDate'] = $this->lastActionDate;
    $dict['isOpen'] = $this->isOpen;
    $dict['sessionLifetime'] = $this->sessionLifetime;
    $dict['sessionKey'] = $this->sessionKey;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['sessionId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "sessionId", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['sessionStartDate'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "sessionStartDate", "public" => false, "dba_mapping" => false];
    $dict['lastActionDate'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lastActionDate", "public" => false, "dba_mapping" => false];
    $dict['isOpen'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "isOpen", "public" => false, "dba_mapping" => false];
    $dict['sessionLifetime'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "sessionLifetime", "public" => false, "dba_mapping" => false];
    $dict['sessionKey'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "sessionKey", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "sessionId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->sessionId;
  }

  public function getId(): ?int {
    return $this->sessionId;
  }

  public function setId($id): void {
    $this->sessionId = $id;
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

  public function getSessionStartDate(): ?int {
    return $this->sessionStartDate;
  }

  public function setSessionStartDate(?int $sessionStartDate): void {
    $this->sessionStartDate = $sessionStartDate;
  }

  public function getLastActionDate(): ?int {
    return $this->lastActionDate;
  }

  public function setLastActionDate(?int $lastActionDate): void {
    $this->lastActionDate = $lastActionDate;
  }

  public function getIsOpen(): ?int {
    return $this->isOpen;
  }

  public function setIsOpen(?int $isOpen): void {
    $this->isOpen = $isOpen;
  }

  public function getSessionLifetime(): ?int {
    return $this->sessionLifetime;
  }

  public function setSessionLifetime(?int $sessionLifetime): void {
    $this->sessionLifetime = $sessionLifetime;
  }

  public function getSessionKey(): ?string {
    return $this->sessionKey;
  }

  public function setSessionKey(?string $sessionKey): void {
    $this->sessionKey = $sessionKey;
  }

  public const SESSION_ID = "sessionId";
  public const USER_ID = "userId";
  public const SESSION_START_DATE = "sessionStartDate";
  public const LAST_ACTION_DATE = "lastActionDate";
  public const IS_OPEN = "isOpen";
  public const SESSION_LIFETIME = "sessionLifetime";
  public const SESSION_KEY = "sessionKey";

  public const PERM_CREATE = "permSessionCreate";
  public const PERM_READ = "permSessionRead";
  public const PERM_UPDATE = "permSessionUpdate";
  public const PERM_DELETE = "permSessionDelete";
}
