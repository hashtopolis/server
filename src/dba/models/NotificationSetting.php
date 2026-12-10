<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class NotificationSetting extends AbstractModel {
  private ?int $notificationSettingId;
  private ?string $action;
  private ?int $objectId;
  private ?string $notification;
  private ?int $userId;
  private ?string $receiver;
  private ?int $isActive;

  public function __construct(?int $notificationSettingId, ?string $action, ?int $objectId, ?string $notification, ?int $userId, ?string $receiver, ?int $isActive) {
    $this->notificationSettingId = $notificationSettingId;
    $this->action = $action;
    $this->objectId = $objectId;
    $this->notification = $notification;
    $this->userId = $userId;
    $this->receiver = $receiver;
    $this->isActive = $isActive;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['notificationSettingId'] = $this->notificationSettingId;
    $dict['action'] = $this->action;
    $dict['objectId'] = $this->objectId;
    $dict['notification'] = $this->notification;
    $dict['userId'] = $this->userId;
    $dict['receiver'] = $this->receiver;
    $dict['isActive'] = $this->isActive;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['notificationSettingId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "notificationSettingId", "public" => false, "dba_mapping" => false];
    $dict['action'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => ["taskComplete" => "Task completed", "agentError" => "Agent error", "ownAgentError" => "Own agent error", "logError" => "Log error", "newTask" => "New task", "newHashlist" => "New hashlist", "hashlistAllCracked" => "Hashlist all cracked", "hashlistCrackedHash" => "Hashlist cracked hash", "userCreated" => "User created", "userDeleted" => "User deleted", "userLoginFailed" => "User login failed", "logWarn" => "Log warning", "logFatal" => "Log fatal", "newAgent" => "New agent", "deleteTask" => "Delete task", "deleteHashlist" => "Delete hashlist", "deleteAgent" => "Delete agent", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "action", "public" => false, "dba_mapping" => false];
    $dict['objectId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "objectId", "public" => false, "dba_mapping" => false];
    $dict['notification'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "notification", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['receiver'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "receiver", "public" => false, "dba_mapping" => false];
    $dict['isActive'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isActive", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "notificationSettingId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->notificationSettingId;
  }

  public function getId(): ?int {
    return $this->notificationSettingId;
  }

  public function setId($id): void {
    $this->notificationSettingId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAction(): ?string {
    return $this->action;
  }

  public function setAction(?string $action): void {
    $this->action = $action;
  }

  public function getObjectId(): ?int {
    return $this->objectId;
  }

  public function setObjectId(?int $objectId): void {
    $this->objectId = $objectId;
  }

  public function getNotification(): ?string {
    return $this->notification;
  }

  public function setNotification(?string $notification): void {
    $this->notification = $notification;
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getReceiver(): ?string {
    return $this->receiver;
  }

  public function setReceiver(?string $receiver): void {
    $this->receiver = $receiver;
  }

  public function getIsActive(): ?int {
    return $this->isActive;
  }

  public function setIsActive(?int $isActive): void {
    $this->isActive = $isActive;
  }

  public const NOTIFICATION_SETTING_ID = "notificationSettingId";
  public const ACTION = "action";
  public const OBJECT_ID = "objectId";
  public const NOTIFICATION = "notification";
  public const USER_ID = "userId";
  public const RECEIVER = "receiver";
  public const IS_ACTIVE = "isActive";

  public const PERM_CREATE = "permNotificationSettingCreate";
  public const PERM_READ = "permNotificationSettingRead";
  public const PERM_UPDATE = "permNotificationSettingUpdate";
  public const PERM_DELETE = "permNotificationSettingDelete";
}
