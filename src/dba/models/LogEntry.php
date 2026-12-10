<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class LogEntry extends AbstractModel {
  private ?int $logEntryId;
  private ?string $issuer;
  private ?string $issuerId;
  private ?string $level;
  private ?string $message;
  private ?int $time;

  public function __construct(?int $logEntryId, ?string $issuer, ?string $issuerId, ?string $level, ?string $message, ?int $time) {
    $this->logEntryId = $logEntryId;
    $this->issuer = $issuer;
    $this->issuerId = $issuerId;
    $this->level = $level;
    $this->message = $message;
    $this->time = $time;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['logEntryId'] = $this->logEntryId;
    $dict['issuer'] = $this->issuer;
    $dict['issuerId'] = $this->issuerId;
    $dict['level'] = $this->level;
    $dict['message'] = $this->message;
    $dict['time'] = $this->time;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['logEntryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "logEntryId", "public" => false, "dba_mapping" => false];
    $dict['issuer'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => ["API" => "API", "User" => "User", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "issuer", "public" => false, "dba_mapping" => false];
    $dict['issuerId'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "issuerId", "public" => false, "dba_mapping" => false];
    $dict['level'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => ["warning" => "Warning", "error" => "Error", "fatal error" => "Fatal error", "information" => "Information", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "level", "public" => false, "dba_mapping" => false];
    $dict['message'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "message", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "logEntryId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->logEntryId;
  }

  public function getId(): ?int {
    return $this->logEntryId;
  }

  public function setId($id): void {
    $this->logEntryId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getIssuer(): ?string {
    return $this->issuer;
  }

  public function setIssuer(?string $issuer): void {
    $this->issuer = $issuer;
  }

  public function getIssuerId(): ?string {
    return $this->issuerId;
  }

  public function setIssuerId(?string $issuerId): void {
    $this->issuerId = $issuerId;
  }

  public function getLevel(): ?string {
    return $this->level;
  }

  public function setLevel(?string $level): void {
    $this->level = $level;
  }

  public function getMessage(): ?string {
    return $this->message;
  }

  public function setMessage(?string $message): void {
    $this->message = $message;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public const LOG_ENTRY_ID = "logEntryId";
  public const ISSUER = "issuer";
  public const ISSUER_ID = "issuerId";
  public const LEVEL = "level";
  public const MESSAGE = "message";
  public const TIME = "time";

  public const PERM_CREATE = "permLogEntryCreate";
  public const PERM_READ = "permLogEntryRead";
  public const PERM_UPDATE = "permLogEntryUpdate";
  public const PERM_DELETE = "permLogEntryDelete";
}
