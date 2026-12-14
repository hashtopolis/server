<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Zap extends AbstractModel {
  private ?int $zapId;
  private ?string $hash;
  private ?int $solveTime;
  private ?int $agentId;
  private ?int $hashlistId;

  public function __construct(?int $zapId, ?string $hash, ?int $solveTime, ?int $agentId, ?int $hashlistId) {
    $this->zapId = $zapId;
    $this->hash = $hash;
    $this->solveTime = $solveTime;
    $this->agentId = $agentId;
    $this->hashlistId = $hashlistId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['zapId'] = $this->zapId;
    $dict['hash'] = $this->hash;
    $dict['solveTime'] = $this->solveTime;
    $dict['agentId'] = $this->agentId;
    $dict['hashlistId'] = $this->hashlistId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['zapId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "zapId", "public" => false, "dba_mapping" => false];
    $dict['hash'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hash", "public" => false, "dba_mapping" => false];
    $dict['solveTime'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "solveTime", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "zapId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->zapId;
  }

  public function getId(): ?int {
    return $this->zapId;
  }

  public function setId($id): void {
    $this->zapId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getHash(): ?string {
    return $this->hash;
  }

  public function setHash(?string $hash): void {
    $this->hash = $hash;
  }

  public function getSolveTime(): ?int {
    return $this->solveTime;
  }

  public function setSolveTime(?int $solveTime): void {
    $this->solveTime = $solveTime;
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getHashlistId(): ?int {
    return $this->hashlistId;
  }

  public function setHashlistId(?int $hashlistId): void {
    $this->hashlistId = $hashlistId;
  }

  public const ZAP_ID = "zapId";
  public const HASH = "hash";
  public const SOLVE_TIME = "solveTime";
  public const AGENT_ID = "agentId";
  public const HASHLIST_ID = "hashlistId";

  public const PERM_CREATE = "permZapCreate";
  public const PERM_READ = "permZapRead";
  public const PERM_UPDATE = "permZapUpdate";
  public const PERM_DELETE = "permZapDelete";
}
