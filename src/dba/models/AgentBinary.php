<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class AgentBinary extends AbstractModel {
  private ?int $agentBinaryId;
  private ?string $binaryType;
  private ?string $version;
  private ?string $operatingSystems;
  private ?string $filename;
  private ?string $updateTrack;
  private ?string $updateAvailable;

  public function __construct(?int $agentBinaryId, ?string $binaryType, ?string $version, ?string $operatingSystems, ?string $filename, ?string $updateTrack, ?string $updateAvailable) {
    $this->agentBinaryId = $agentBinaryId;
    $this->binaryType = $binaryType;
    $this->version = $version;
    $this->operatingSystems = $operatingSystems;
    $this->filename = $filename;
    $this->updateTrack = $updateTrack;
    $this->updateAvailable = $updateAvailable;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['agentBinaryId'] = $this->agentBinaryId;
    $dict['binaryType'] = $this->binaryType;
    $dict['version'] = $this->version;
    $dict['operatingSystems'] = $this->operatingSystems;
    $dict['filename'] = $this->filename;
    $dict['updateTrack'] = $this->updateTrack;
    $dict['updateAvailable'] = $this->updateAvailable;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['agentBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "agentBinaryId", "public" => false, "dba_mapping" => false];
    $dict['binaryType'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "binaryType", "public" => false, "dba_mapping" => false];
    $dict['version'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "version", "public" => false, "dba_mapping" => false];
    $dict['operatingSystems'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "operatingSystems", "public" => false, "dba_mapping" => false];
    $dict['filename'] = ['read_only' => false, "type" => "str(50)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "filename", "public" => false, "dba_mapping" => false];
    $dict['updateTrack'] = ['read_only' => false, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "updateTrack", "public" => false, "dba_mapping" => false];
    $dict['updateAvailable'] = ['read_only' => true, "type" => "str(20)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "updateAvailable", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "agentBinaryId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->agentBinaryId;
  }

  public function getId(): ?int {
    return $this->agentBinaryId;
  }

  public function setId($id): void {
    $this->agentBinaryId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getBinaryType(): ?string {
    return $this->binaryType;
  }

  public function setBinaryType(?string $binaryType): void {
    $this->binaryType = $binaryType;
  }

  public function getVersion(): ?string {
    return $this->version;
  }

  public function setVersion(?string $version): void {
    $this->version = $version;
  }

  public function getOperatingSystems(): ?string {
    return $this->operatingSystems;
  }

  public function setOperatingSystems(?string $operatingSystems): void {
    $this->operatingSystems = $operatingSystems;
  }

  public function getFilename(): ?string {
    return $this->filename;
  }

  public function setFilename(?string $filename): void {
    $this->filename = $filename;
  }

  public function getUpdateTrack(): ?string {
    return $this->updateTrack;
  }

  public function setUpdateTrack(?string $updateTrack): void {
    $this->updateTrack = $updateTrack;
  }

  public function getUpdateAvailable(): ?string {
    return $this->updateAvailable;
  }

  public function setUpdateAvailable(?string $updateAvailable): void {
    $this->updateAvailable = $updateAvailable;
  }

  public const AGENT_BINARY_ID = "agentBinaryId";
  public const BINARY_TYPE = "binaryType";
  public const VERSION = "version";
  public const OPERATING_SYSTEMS = "operatingSystems";
  public const FILENAME = "filename";
  public const UPDATE_TRACK = "updateTrack";
  public const UPDATE_AVAILABLE = "updateAvailable";

  public const PERM_CREATE = "permAgentBinaryCreate";
  public const PERM_READ = "permAgentBinaryRead";
  public const PERM_UPDATE = "permAgentBinaryUpdate";
  public const PERM_DELETE = "permAgentBinaryDelete";
}
