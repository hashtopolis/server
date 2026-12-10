<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class HealthCheck extends AbstractModel {
  private ?int $healthCheckId;
  private ?int $time;
  private ?int $status;
  private ?int $checkType;
  private ?int $hashtypeId;
  private ?int $crackerBinaryId;
  private ?int $expectedCracks;
  private ?string $attackCmd;

  public function __construct(?int $healthCheckId, ?int $time, ?int $status, ?int $checkType, ?int $hashtypeId, ?int $crackerBinaryId, ?int $expectedCracks, ?string $attackCmd) {
    $this->healthCheckId = $healthCheckId;
    $this->time = $time;
    $this->status = $status;
    $this->checkType = $checkType;
    $this->hashtypeId = $hashtypeId;
    $this->crackerBinaryId = $crackerBinaryId;
    $this->expectedCracks = $expectedCracks;
    $this->attackCmd = $attackCmd;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['healthCheckId'] = $this->healthCheckId;
    $dict['time'] = $this->time;
    $dict['status'] = $this->status;
    $dict['checkType'] = $this->checkType;
    $dict['hashtypeId'] = $this->hashtypeId;
    $dict['crackerBinaryId'] = $this->crackerBinaryId;
    $dict['expectedCracks'] = $this->expectedCracks;
    $dict['attackCmd'] = $this->attackCmd;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['healthCheckId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "healthCheckId", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];
    $dict['status'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [-1 => "Aborted", 0 => "Pending", 1 => "Completed", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "status", "public" => false, "dba_mapping" => false];
    $dict['checkType'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => [0 => "Brute-Force", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "checkType", "public" => false, "dba_mapping" => false];
    $dict['hashtypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [0 => "MD5", 3200 => "Bcrypt", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashtypeId", "public" => false, "dba_mapping" => false];
    $dict['crackerBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackerBinaryId", "public" => false, "dba_mapping" => false];
    $dict['expectedCracks'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "expectedCracks", "public" => false, "dba_mapping" => false];
    $dict['attackCmd'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "attackCmd", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "healthCheckId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->healthCheckId;
  }

  public function getId(): ?int {
    return $this->healthCheckId;
  }

  public function setId($id): void {
    $this->healthCheckId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public function getStatus(): ?int {
    return $this->status;
  }

  public function setStatus(?int $status): void {
    $this->status = $status;
  }

  public function getCheckType(): ?int {
    return $this->checkType;
  }

  public function setCheckType(?int $checkType): void {
    $this->checkType = $checkType;
  }

  public function getHashtypeId(): ?int {
    return $this->hashtypeId;
  }

  public function setHashtypeId(?int $hashtypeId): void {
    $this->hashtypeId = $hashtypeId;
  }

  public function getCrackerBinaryId(): ?int {
    return $this->crackerBinaryId;
  }

  public function setCrackerBinaryId(?int $crackerBinaryId): void {
    $this->crackerBinaryId = $crackerBinaryId;
  }

  public function getExpectedCracks(): ?int {
    return $this->expectedCracks;
  }

  public function setExpectedCracks(?int $expectedCracks): void {
    $this->expectedCracks = $expectedCracks;
  }

  public function getAttackCmd(): ?string {
    return $this->attackCmd;
  }

  public function setAttackCmd(?string $attackCmd): void {
    $this->attackCmd = $attackCmd;
  }

  public const HEALTH_CHECK_ID = "healthCheckId";
  public const TIME = "time";
  public const STATUS = "status";
  public const CHECK_TYPE = "checkType";
  public const HASHTYPE_ID = "hashtypeId";
  public const CRACKER_BINARY_ID = "crackerBinaryId";
  public const EXPECTED_CRACKS = "expectedCracks";
  public const ATTACK_CMD = "attackCmd";

  public const PERM_CREATE = "permHealthCheckCreate";
  public const PERM_READ = "permHealthCheckRead";
  public const PERM_UPDATE = "permHealthCheckUpdate";
  public const PERM_DELETE = "permHealthCheckDelete";
}
