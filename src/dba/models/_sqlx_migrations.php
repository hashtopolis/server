<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class _sqlx_migrations extends AbstractModel {
  private ?string $version;
  private ?string $description;
  private ?string $installed_on;
  private ?int $success;
  private ?string $checksum;
  private ?int $execution_time;

  public function __construct(?string $version, ?string $description, ?string $installed_on, ?int $success, ?string $checksum, ?int $execution_time) {
    $this->version = $version;
    $this->description = $description;
    $this->installed_on = $installed_on;
    $this->success = $success;
    $this->checksum = $checksum;
    $this->execution_time = $execution_time;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['version'] = $this->version;
    $dict['description'] = $this->description;
    $dict['installed_on'] = $this->installed_on;
    $dict['success'] = $this->success;
    $dict['checksum'] = $this->checksum;
    $dict['execution_time'] = $this->execution_time;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['version'] = ['read_only' => true, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "version", "public" => false, "dba_mapping" => false];
    $dict['description'] = ['read_only' => true, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "description", "public" => false, "dba_mapping" => false];
    $dict['installed_on'] = ['read_only' => true, "type" => "datetime", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "installed_on", "public" => false, "dba_mapping" => false];
    $dict['success'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "success", "public" => false, "dba_mapping" => false];
    $dict['checksum'] = ['read_only' => true, "type" => "binary", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "checksum", "public" => false, "dba_mapping" => false];
    $dict['execution_time'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "execution_time", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "version";
  }

  public function getPrimaryKeyValue(): ?string {
    return $this->version;
  }

  public function getId(): ?string {
    return $this->version;
  }

  public function setId($id): void {
    $this->version = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getDescription(): ?string {
    return $this->description;
  }

  public function setDescription(?string $description): void {
    $this->description = $description;
  }

  public function getInstalled_on(): ?string {
    return $this->installed_on;
  }

  public function setInstalled_on(?string $installed_on): void {
    $this->installed_on = $installed_on;
  }

  public function getSuccess(): ?int {
    return $this->success;
  }

  public function setSuccess(?int $success): void {
    $this->success = $success;
  }

  public function getChecksum(): ?string {
    return $this->checksum;
  }

  public function setChecksum(?string $checksum): void {
    $this->checksum = $checksum;
  }

  public function getExecution_time(): ?int {
    return $this->execution_time;
  }

  public function setExecution_time(?int $execution_time): void {
    $this->execution_time = $execution_time;
  }

  public const VERSION = "version";
  public const DESCRIPTION = "description";
  public const INSTALLED__ON = "installed_on";
  public const SUCCESS = "success";
  public const CHECKSUM = "checksum";
  public const EXECUTION__TIME = "execution_time";

  public const PERM_CREATE = "perm_sqlx_migrationsCreate";
  public const PERM_READ = "perm_sqlx_migrationsRead";
  public const PERM_UPDATE = "perm_sqlx_migrationsUpdate";
  public const PERM_DELETE = "perm_sqlx_migrationsDelete";
}
