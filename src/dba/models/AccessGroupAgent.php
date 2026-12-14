<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AccessGroupAgent extends AbstractModel {
  private ?int $accessGroupAgentId;
  private ?int $accessGroupId;
  private ?int $agentId;

  public function __construct(?int $accessGroupAgentId, ?int $accessGroupId, ?int $agentId) {
    $this->accessGroupAgentId = $accessGroupAgentId;
    $this->accessGroupId = $accessGroupId;
    $this->agentId = $agentId;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['accessGroupAgentId'] = $this->accessGroupAgentId;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['agentId'] = $this->agentId;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['accessGroupAgentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "accessGroupAgentId", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['agentId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "agentId", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "accessGroupAgentId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->accessGroupAgentId;
  }

  public function getId(): ?int {
    return $this->accessGroupAgentId;
  }

  public function setId($id): void {
    $this->accessGroupAgentId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public function getAgentId(): ?int {
    return $this->agentId;
  }

  public function setAgentId(?int $agentId): void {
    $this->agentId = $agentId;
  }

  public const ACCESS_GROUP_AGENT_ID = "accessGroupAgentId";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const AGENT_ID = "agentId";

  public const PERM_CREATE = "permAccessGroupAgentCreate";
  public const PERM_READ = "permAccessGroupAgentRead";
  public const PERM_UPDATE = "permAccessGroupAgentUpdate";
  public const PERM_DELETE = "permAccessGroupAgentDelete";
}
