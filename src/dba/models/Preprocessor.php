<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Preprocessor extends AbstractModel {
  private ?int $preprocessorId;
  private ?string $name;
  private ?string $url;
  private ?string $binaryName;
  private ?string $keyspaceCommand;
  private ?string $skipCommand;
  private ?string $limitCommand;

  public function __construct(?int $preprocessorId, ?string $name, ?string $url, ?string $binaryName, ?string $keyspaceCommand, ?string $skipCommand, ?string $limitCommand) {
    $this->preprocessorId = $preprocessorId;
    $this->name = $name;
    $this->url = $url;
    $this->binaryName = $binaryName;
    $this->keyspaceCommand = $keyspaceCommand;
    $this->skipCommand = $skipCommand;
    $this->limitCommand = $limitCommand;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['preprocessorId'] = $this->preprocessorId;
    $dict['name'] = $this->name;
    $dict['url'] = $this->url;
    $dict['binaryName'] = $this->binaryName;
    $dict['keyspaceCommand'] = $this->keyspaceCommand;
    $dict['skipCommand'] = $this->skipCommand;
    $dict['limitCommand'] = $this->limitCommand;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['preprocessorId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "preprocessorId", "public" => false, "dba_mapping" => false];
    $dict['name'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "name", "public" => false, "dba_mapping" => false];
    $dict['url'] = ['read_only' => false, "type" => "str(512)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "url", "public" => false, "dba_mapping" => false];
    $dict['binaryName'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "binaryName", "public" => false, "dba_mapping" => false];
    $dict['keyspaceCommand'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "keyspaceCommand", "public" => false, "dba_mapping" => false];
    $dict['skipCommand'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "skipCommand", "public" => false, "dba_mapping" => false];
    $dict['limitCommand'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "limitCommand", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "preprocessorId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->preprocessorId;
  }

  public function getId(): ?int {
    return $this->preprocessorId;
  }

  public function setId($id): void {
    $this->preprocessorId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getName(): ?string {
    return $this->name;
  }

  public function setName(?string $name): void {
    $this->name = $name;
  }

  public function getUrl(): ?string {
    return $this->url;
  }

  public function setUrl(?string $url): void {
    $this->url = $url;
  }

  public function getBinaryName(): ?string {
    return $this->binaryName;
  }

  public function setBinaryName(?string $binaryName): void {
    $this->binaryName = $binaryName;
  }

  public function getKeyspaceCommand(): ?string {
    return $this->keyspaceCommand;
  }

  public function setKeyspaceCommand(?string $keyspaceCommand): void {
    $this->keyspaceCommand = $keyspaceCommand;
  }

  public function getSkipCommand(): ?string {
    return $this->skipCommand;
  }

  public function setSkipCommand(?string $skipCommand): void {
    $this->skipCommand = $skipCommand;
  }

  public function getLimitCommand(): ?string {
    return $this->limitCommand;
  }

  public function setLimitCommand(?string $limitCommand): void {
    $this->limitCommand = $limitCommand;
  }

  public const PREPROCESSOR_ID = "preprocessorId";
  public const NAME = "name";
  public const URL = "url";
  public const BINARY_NAME = "binaryName";
  public const KEYSPACE_COMMAND = "keyspaceCommand";
  public const SKIP_COMMAND = "skipCommand";
  public const LIMIT_COMMAND = "limitCommand";

  public const PERM_CREATE = "permPreprocessorCreate";
  public const PERM_READ = "permPreprocessorRead";
  public const PERM_UPDATE = "permPreprocessorUpdate";
  public const PERM_DELETE = "permPreprocessorDelete";
}
