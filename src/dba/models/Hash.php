<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Hash extends AbstractModel {
  private ?int $hashId;
  private ?int $hashlistId;
  private ?string $hash;
  private ?string $salt;
  private ?string $plaintext;
  private ?int $timeCracked;
  private ?int $chunkId;
  private ?int $isCracked;
  private ?int $crackPos;

  public function __construct(?int $hashId, ?int $hashlistId, ?string $hash, ?string $salt, ?string $plaintext, ?int $timeCracked, ?int $chunkId, ?int $isCracked, ?int $crackPos) {
    $this->hashId = $hashId;
    $this->hashlistId = $hashlistId;
    $this->hash = $hash;
    $this->salt = $salt;
    $this->plaintext = $plaintext;
    $this->timeCracked = $timeCracked;
    $this->chunkId = $chunkId;
    $this->isCracked = $isCracked;
    $this->crackPos = $crackPos;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['hashId'] = $this->hashId;
    $dict['hashlistId'] = $this->hashlistId;
    $dict['hash'] = $this->hash;
    $dict['salt'] = $this->salt;
    $dict['plaintext'] = $this->plaintext;
    $dict['timeCracked'] = $this->timeCracked;
    $dict['chunkId'] = $this->chunkId;
    $dict['isCracked'] = $this->isCracked;
    $dict['crackPos'] = $this->crackPos;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['hashId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "hashId", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];
    $dict['hash'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hash", "public" => false, "dba_mapping" => false, "sort_expression" => "LEFT(%s, 1024)"];
    $dict['salt'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "salt", "public" => false, "dba_mapping" => false];
    $dict['plaintext'] = ['read_only' => false, "type" => "str(256)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "plaintext", "public" => false, "dba_mapping" => false];
    $dict['timeCracked'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "timeCracked", "public" => false, "dba_mapping" => false];
    $dict['chunkId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkId", "public" => false, "dba_mapping" => false];
    $dict['isCracked'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isCracked", "public" => false, "dba_mapping" => false];
    $dict['crackPos'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackPos", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "hashId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->hashId;
  }

  public function getId(): ?int {
    return $this->hashId;
  }

  public function setId($id): void {
    $this->hashId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getHashlistId(): ?int {
    return $this->hashlistId;
  }

  public function setHashlistId(?int $hashlistId): void {
    $this->hashlistId = $hashlistId;
  }

  public function getHash(): ?string {
    return $this->hash;
  }

  public function setHash(?string $hash): void {
    $this->hash = $hash;
  }

  public function getSalt(): ?string {
    return $this->salt;
  }

  public function setSalt(?string $salt): void {
    $this->salt = $salt;
  }

  public function getPlaintext(): ?string {
    return $this->plaintext;
  }

  public function setPlaintext(?string $plaintext): void {
    $this->plaintext = $plaintext;
  }

  public function getTimeCracked(): ?int {
    return $this->timeCracked;
  }

  public function setTimeCracked(?int $timeCracked): void {
    $this->timeCracked = $timeCracked;
  }

  public function getChunkId(): ?int {
    return $this->chunkId;
  }

  public function setChunkId(?int $chunkId): void {
    $this->chunkId = $chunkId;
  }

  public function getIsCracked(): ?int {
    return $this->isCracked;
  }

  public function setIsCracked(?int $isCracked): void {
    $this->isCracked = $isCracked;
  }

  public function getCrackPos(): ?int {
    return $this->crackPos;
  }

  public function setCrackPos(?int $crackPos): void {
    $this->crackPos = $crackPos;
  }

  public const HASH_ID = "hashId";
  public const HASHLIST_ID = "hashlistId";
  public const HASH = "hash";
  public const SALT = "salt";
  public const PLAINTEXT = "plaintext";
  public const TIME_CRACKED = "timeCracked";
  public const CHUNK_ID = "chunkId";
  public const IS_CRACKED = "isCracked";
  public const CRACK_POS = "crackPos";

  public const PERM_CREATE = "permHashCreate";
  public const PERM_READ = "permHashRead";
  public const PERM_UPDATE = "permHashUpdate";
  public const PERM_DELETE = "permHashDelete";
}
