<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class BackgroundJob extends AbstractModel {
  private ?int $backgroundJobId;
  private ?string $jobType;
  private ?string $payload;
  private ?int $status;
  private ?int $userId;
  private ?int $createdAt;
  private ?int $startedAt;
  private ?int $finishedAt;
  private ?int $exitCode;
  private ?string $resultMessage;

  public function __construct(?int $backgroundJobId, ?string $jobType, ?string $payload, ?int $status, ?int $userId, ?int $createdAt, ?int $startedAt, ?int $finishedAt, ?int $exitCode, ?string $resultMessage) {
    $this->backgroundJobId = $backgroundJobId;
    $this->jobType = $jobType;
    $this->payload = $payload;
    $this->status = $status;
    $this->userId = $userId;
    $this->createdAt = $createdAt;
    $this->startedAt = $startedAt;
    $this->finishedAt = $finishedAt;
    $this->exitCode = $exitCode;
    $this->resultMessage = $resultMessage;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['backgroundJobId'] = $this->backgroundJobId;
    $dict['jobType'] = $this->jobType;
    $dict['payload'] = $this->payload;
    $dict['status'] = $this->status;
    $dict['userId'] = $this->userId;
    $dict['createdAt'] = $this->createdAt;
    $dict['startedAt'] = $this->startedAt;
    $dict['finishedAt'] = $this->finishedAt;
    $dict['exitCode'] = $this->exitCode;
    $dict['resultMessage'] = $this->resultMessage;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['backgroundJobId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "backgroundJobId", "public" => false, "dba_mapping" => false];
    $dict['jobType'] = ['read_only' => true, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "jobType", "public" => false, "dba_mapping" => false];
    $dict['payload'] = ['read_only' => true, "type" => "json", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "payload", "public" => false, "dba_mapping" => false];
    $dict['status'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [-1 => "Failed", 0 => "Pending", 1 => "Running", 2 => "Done", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "status", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['createdAt'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "createdAt", "public" => false, "dba_mapping" => false];
    $dict['startedAt'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "startedAt", "public" => false, "dba_mapping" => false];
    $dict['finishedAt'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "finishedAt", "public" => false, "dba_mapping" => false];
    $dict['exitCode'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "exitCode", "public" => false, "dba_mapping" => false];
    $dict['resultMessage'] = ['read_only' => true, "type" => "str(1024)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "resultMessage", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "backgroundJobId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->backgroundJobId;
  }

  public function getId(): ?int {
    return $this->backgroundJobId;
  }

  public function setId($id): void {
    $this->backgroundJobId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getJobType(): ?string {
    return $this->jobType;
  }

  public function setJobType(?string $jobType): void {
    $this->jobType = $jobType;
  }

  public function getPayload(): ?string {
    return $this->payload;
  }

  public function setPayload(?string $payload): void {
    $this->payload = $payload;
  }

  public function getStatus(): ?int {
    return $this->status;
  }

  public function setStatus(?int $status): void {
    $this->status = $status;
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getCreatedAt(): ?int {
    return $this->createdAt;
  }

  public function setCreatedAt(?int $createdAt): void {
    $this->createdAt = $createdAt;
  }

  public function getStartedAt(): ?int {
    return $this->startedAt;
  }

  public function setStartedAt(?int $startedAt): void {
    $this->startedAt = $startedAt;
  }

  public function getFinishedAt(): ?int {
    return $this->finishedAt;
  }

  public function setFinishedAt(?int $finishedAt): void {
    $this->finishedAt = $finishedAt;
  }

  public function getExitCode(): ?int {
    return $this->exitCode;
  }

  public function setExitCode(?int $exitCode): void {
    $this->exitCode = $exitCode;
  }

  public function getResultMessage(): ?string {
    return $this->resultMessage;
  }

  public function setResultMessage(?string $resultMessage): void {
    $this->resultMessage = $resultMessage;
  }

  public const BACKGROUND_JOB_ID = "backgroundJobId";
  public const JOB_TYPE = "jobType";
  public const PAYLOAD = "payload";
  public const STATUS = "status";
  public const USER_ID = "userId";
  public const CREATED_AT = "createdAt";
  public const STARTED_AT = "startedAt";
  public const FINISHED_AT = "finishedAt";
  public const EXIT_CODE = "exitCode";
  public const RESULT_MESSAGE = "resultMessage";

  public const PERM_CREATE = "permBackgroundJobCreate";
  public const PERM_READ = "permBackgroundJobRead";
  public const PERM_UPDATE = "permBackgroundJobUpdate";
  public const PERM_DELETE = "permBackgroundJobDelete";
}
