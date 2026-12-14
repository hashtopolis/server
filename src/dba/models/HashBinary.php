<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class HashBinary extends AbstractModel {
  private ?int $hashBinaryId;
  private ?int $hashlistId;
  private ?string $essid;
  private ?string $hash;
  private ?string $plaintext;
  private ?int $timeCracked;
  private ?int $chunkId;
  private ?int $isCracked;
  private ?int $crackPos;

  public function __construct(?int $hashBinaryId, ?int $hashlistId, ?string $essid, ?string $hash, ?string $plaintext, ?int $timeCracked, ?int $chunkId, ?int $isCracked, ?int $crackPos) {
    $this->hashBinaryId = $hashBinaryId;
    $this->hashlistId = $hashlistId;
    $this->essid = $essid;
    $this->hash = $hash;
    $this->plaintext = $plaintext;
    $this->timeCracked = $timeCracked;
    $this->chunkId = $chunkId;
    $this->isCracked = $isCracked;
    $this->crackPos = $crackPos;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['hashBinaryId'] = $this->hashBinaryId;
    $dict['hashlistId'] = $this->hashlistId;
    $dict['essid'] = $this->essid;
    $dict['hash'] = $this->hash;
    $dict['plaintext'] = $this->plaintext;
    $dict['timeCracked'] = $this->timeCracked;
    $dict['chunkId'] = $this->chunkId;
    $dict['isCracked'] = $this->isCracked;
    $dict['crackPos'] = $this->crackPos;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['hashBinaryId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "hashBinaryId", "public" => false, "dba_mapping" => false];
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];
    $dict['essid'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "essid", "public" => false, "dba_mapping" => false];
    $dict['hash'] = ['read_only' => false, "type" => "str(4294967295)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hash", "public" => false, "dba_mapping" => false];
    $dict['plaintext'] = ['read_only' => false, "type" => "str(1024)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "plaintext", "public" => false, "dba_mapping" => false];
    $dict['timeCracked'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "timeCracked", "public" => false, "dba_mapping" => false];
    $dict['chunkId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "chunkId", "public" => false, "dba_mapping" => false];
    $dict['isCracked'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isCracked", "public" => false, "dba_mapping" => false];
    $dict['crackPos'] = ['read_only' => false, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "crackPos", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "hashBinaryId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->hashBinaryId;
  }

  public function getId(): ?int {
    return $this->hashBinaryId;
  }

  public function setId($id): void {
    $this->hashBinaryId = $id;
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

  public function getEssid(): ?string {
    return $this->essid;
  }

  public function setEssid(?string $essid): void {
    $this->essid = $essid;
  }

  public function getHash(): ?string {
    return $this->hash;
  }

  public function setHash(?string $hash): void {
    $this->hash = $hash;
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

  public const HASH_BINARY_ID = "hashBinaryId";
  public const HASHLIST_ID = "hashlistId";
  public const ESSID = "essid";
  public const HASH = "hash";
  public const PLAINTEXT = "plaintext";
  public const TIME_CRACKED = "timeCracked";
  public const CHUNK_ID = "chunkId";
  public const IS_CRACKED = "isCracked";
  public const CRACK_POS = "crackPos";

  public const PERM_CREATE = "permHashBinaryCreate";
  public const PERM_READ = "permHashBinaryRead";
  public const PERM_UPDATE = "permHashBinaryUpdate";
  public const PERM_DELETE = "permHashBinaryDelete";
}
