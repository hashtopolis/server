<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AgentZap extends AbstractModel {
  private ?int $agentZapId;
  private ?int $agentId;
  private ?int $lastZapId;

  public function __construct(?int $agentZapId, ?int $agentId, ?int $lastZapId) {
    $this->agentZapId = $agentZapId;
    $this->agentId = $agentId;
    $this->lastZapId = $lastZapId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['agentZapId'] = $this->agentZapId;
    $dict['agentId'] = $this->agentId;
    $dict['lastZapId'] = $this->lastZapId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['agentZapId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "agentZapId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];
    $dict['lastZapId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => true, "private" => false, "alias" => "lastZapId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "agentZapId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->agentZapId;
  }

  public function getId(): ?int {
    return $this->agentZapId;
  }

  public function setId($id): void {
    $this->agentZapId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public function getLastZapId(): ?int {
    return $this->lastZapId;
  }

  public function setLastZapId(?int $lastZapId): void {
    $this->lastZapId = $lastZapId;
  }

  public const AGENT_ZAP_ID = "agentZapId";
  public const AGENT_ID = "agentId";
  public const LAST_ZAP_ID = "lastZapId";

  public const PERM_CREATE = "permAgentZapCreate";
  public const PERM_READ = "permAgentZapRead";
  public const PERM_UPDATE = "permAgentZapUpdate";
  public const PERM_DELETE = "permAgentZapDelete";
}
