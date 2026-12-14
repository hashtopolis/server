<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Agent extends AbstractModel {
  private ?int $agentId;
  private ?string $agentName;
  private ?string $uid;
  private ?int $os;
  private ?string $devices;
  private ?string $cmdPars;
  private ?int $ignoreErrors;
  private ?int $isActive;
  private ?int $isTrusted;
  private ?string $token;
  private ?string $lastAct;
  private ?int $lastTime;
  private ?string $lastIp;
  private ?int $userId;
  private ?int $cpuOnly;
  private ?string $clientSignature;

  public function __construct(?int $agentId, ?string $agentName, ?string $uid, ?int $os, ?string $devices, ?string $cmdPars, ?int $ignoreErrors, ?int $isActive, ?int $isTrusted, ?string $token, ?string $lastAct, ?int $lastTime, ?string $lastIp, ?int $userId, ?int $cpuOnly, ?string $clientSignature) {
    $this->agentId = $agentId;
    $this->agentName = $agentName;
    $this->uid = $uid;
    $this->os = $os;
    $this->devices = $devices;
    $this->cmdPars = $cmdPars;
    $this->ignoreErrors = $ignoreErrors;
    $this->isActive = $isActive;
    $this->isTrusted = $isTrusted;
    $this->token = $token;
    $this->lastAct = $lastAct;
    $this->lastTime = $lastTime;
    $this->lastIp = $lastIp;
    $this->userId = $userId;
    $this->cpuOnly = $cpuOnly;
    $this->clientSignature = $clientSignature;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['agentId'] = $this->agentId;
    $dict['agentName'] = $this->agentName;
    $dict['uid'] = $this->uid;
    $dict['os'] = $this->os;
    $dict['devices'] = $this->devices;
    $dict['cmdPars'] = $this->cmdPars;
    $dict['ignoreErrors'] = $this->ignoreErrors;
    $dict['isActive'] = $this->isActive;
    $dict['isTrusted'] = $this->isTrusted;
    $dict['token'] = $this->token;
    $dict['lastAct'] = $this->lastAct;
    $dict['lastTime'] = $this->lastTime;
    $dict['lastIp'] = $this->lastIp;
    $dict['userId'] = $this->userId;
    $dict['cpuOnly'] = $this->cpuOnly;
    $dict['clientSignature'] = $this->clientSignature;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['agentName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "agentName", "public" => false, "dba_mapping" => false];
    $dict['uid'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "uid", "public" => false, "dba_mapping" => false];
    $dict['os'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => [0 => "Linux", 1 => "Windows", 2 => "macOS", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "os", "public" => false, "dba_mapping" => false];
    $dict['devices'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "devices", "public" => false, "dba_mapping" => false];
    $dict['cmdPars'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "cmdPars", "public" => false, "dba_mapping" => false];
    $dict['ignoreErrors'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => [0 => "Deactivate agent on error", 1 => "Keep agent running, but save errors", 2 => "Keep agent running and discard errors", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "ignoreErrors", "public" => false, "dba_mapping" => false];
    $dict['isActive'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isActive", "public" => false, "dba_mapping" => false];
    $dict['isTrusted'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isTrusted", "public" => false, "dba_mapping" => false];
    $dict['token'] = ['read_only' => true, "type" => "str(30)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "token", "public" => false, "dba_mapping" => false];
    $dict['lastAct'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lastAct", "public" => false, "dba_mapping" => false];
    $dict['lastTime'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lastTime", "public" => false, "dba_mapping" => false];
    $dict['lastIp'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "lastIp", "public" => false, "dba_mapping" => false];
    $dict['userId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "userId", "public" => false, "dba_mapping" => false];
    $dict['cpuOnly'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "cpuOnly", "public" => false, "dba_mapping" => false];
    $dict['clientSignature'] = ['read_only' => true, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "clientSignature", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "agentId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->agentId;
  }

  public function getId(): ?int {
    return $this->agentId;
  }

  public function setId($id): void {
    $this->agentId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAgentName(): ?string {
    return $this->agentName;
  }

  public function setAgentName(?string $agentName): void {
    $this->agentName = $agentName;
  }

  public function getUid(): ?string {
    return $this->uid;
  }

  public function setUid(?string $uid): void {
    $this->uid = $uid;
  }

  public function getOs(): ?int {
    return $this->os;
  }

  public function setOs(?int $os): void {
    $this->os = $os;
  }

  public function getDevices(): ?string {
    return $this->devices;
  }

  public function setDevices(?string $devices): void {
    $this->devices = $devices;
  }

  public function getCmdPars(): ?string {
    return $this->cmdPars;
  }

  public function setCmdPars(?string $cmdPars): void {
    $this->cmdPars = $cmdPars;
  }

  public function getIgnoreErrors(): ?int {
    return $this->ignoreErrors;
  }

  public function setIgnoreErrors(?int $ignoreErrors): void {
    $this->ignoreErrors = $ignoreErrors;
  }

  public function getIsActive(): ?int {
    return $this->isActive;
  }

  public function setIsActive(?int $isActive): void {
    $this->isActive = $isActive;
  }

  public function getIsTrusted(): ?int {
    return $this->isTrusted;
  }

  public function setIsTrusted(?int $isTrusted): void {
    $this->isTrusted = $isTrusted;
  }

  public function getToken(): ?string {
    return $this->token;
  }

  public function setToken(?string $token): void {
    $this->token = $token;
  }

  public function getLastAct(): ?string {
    return $this->lastAct;
  }

  public function setLastAct(?string $lastAct): void {
    $this->lastAct = $lastAct;
  }

  public function getLastTime(): ?int {
    return $this->lastTime;
  }

  public function setLastTime(?int $lastTime): void {
    $this->lastTime = $lastTime;
  }

  public function getLastIp(): ?string {
    return $this->lastIp;
  }

  public function setLastIp(?string $lastIp): void {
    $this->lastIp = $lastIp;
  }

  public function getUserId(): ?int {
    return $this->userId;
  }

  public function setUserId(?int $userId): void {
    $this->userId = $userId;
  }

  public function getCpuOnly(): ?int {
    return $this->cpuOnly;
  }

  public function setCpuOnly(?int $cpuOnly): void {
    $this->cpuOnly = $cpuOnly;
  }

  public function getClientSignature(): ?string {
    return $this->clientSignature;
  }

  public function setClientSignature(?string $clientSignature): void {
    $this->clientSignature = $clientSignature;
  }

  public const AGENT_ID = "agentId";
  public const AGENT_NAME = "agentName";
  public const UID = "uid";
  public const OS = "os";
  public const DEVICES = "devices";
  public const CMD_PARS = "cmdPars";
  public const IGNORE_ERRORS = "ignoreErrors";
  public const IS_ACTIVE = "isActive";
  public const IS_TRUSTED = "isTrusted";
  public const TOKEN = "token";
  public const LAST_ACT = "lastAct";
  public const LAST_TIME = "lastTime";
  public const LAST_IP = "lastIp";
  public const USER_ID = "userId";
  public const CPU_ONLY = "cpuOnly";
  public const CLIENT_SIGNATURE = "clientSignature";

  public const PERM_CREATE = "permAgentCreate";
  public const PERM_READ = "permAgentRead";
  public const PERM_UPDATE = "permAgentUpdate";
  public const PERM_DELETE = "permAgentDelete";
}
