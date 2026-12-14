<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class Hashlist extends AbstractModel {
  private ?int $hashlistId;
  private ?string $hashlistName;
  private ?int $format;
  private ?int $hashTypeId;
  private ?int $hashCount;
  private ?string $saltSeparator;
  private ?int $cracked;
  private ?int $isSecret;
  private ?int $hexSalt;
  private ?int $isSalted;
  private ?int $accessGroupId;
  private ?string $notes;
  private ?int $brainId;
  private ?int $brainFeatures;
  private ?int $isArchived;

  public function __construct(?int $hashlistId, ?string $hashlistName, ?int $format, ?int $hashTypeId, ?int $hashCount, ?string $saltSeparator, ?int $cracked, ?int $isSecret, ?int $hexSalt, ?int $isSalted, ?int $accessGroupId, ?string $notes, ?int $brainId, ?int $brainFeatures, ?int $isArchived) {
    $this->hashlistId = $hashlistId;
    $this->hashlistName = $hashlistName;
    $this->format = $format;
    $this->hashTypeId = $hashTypeId;
    $this->hashCount = $hashCount;
    $this->saltSeparator = $saltSeparator;
    $this->cracked = $cracked;
    $this->isSecret = $isSecret;
    $this->hexSalt = $hexSalt;
    $this->isSalted = $isSalted;
    $this->accessGroupId = $accessGroupId;
    $this->notes = $notes;
    $this->brainId = $brainId;
    $this->brainFeatures = $brainFeatures;
    $this->isArchived = $isArchived;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['hashlistId'] = $this->hashlistId;
    $dict['hashlistName'] = $this->hashlistName;
    $dict['format'] = $this->format;
    $dict['hashTypeId'] = $this->hashTypeId;
    $dict['hashCount'] = $this->hashCount;
    $dict['saltSeparator'] = $this->saltSeparator;
    $dict['cracked'] = $this->cracked;
    $dict['isSecret'] = $this->isSecret;
    $dict['hexSalt'] = $this->hexSalt;
    $dict['isSalted'] = $this->isSalted;
    $dict['accessGroupId'] = $this->accessGroupId;
    $dict['notes'] = $this->notes;
    $dict['brainId'] = $this->brainId;
    $dict['brainFeatures'] = $this->brainFeatures;
    $dict['isArchived'] = $this->isArchived;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['hashlistId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "hashlistId", "public" => false, "dba_mapping" => false];
    $dict['hashlistName'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "name", "public" => false, "dba_mapping" => false];
    $dict['format'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [0 => "Hashlist format is PLAIN", 1 => "Hashlist format is WPA", 2 => "Hashlist format is BINARY", 3 => "Hashlist is SUPERHASHLIST", ], "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "format", "public" => false, "dba_mapping" => false];
    $dict['hashTypeId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashTypeId", "public" => false, "dba_mapping" => false];
    $dict['hashCount'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "hashCount", "public" => false, "dba_mapping" => false];
    $dict['saltSeparator'] = ['read_only' => true, "type" => "str(10)", "subtype" => "unset", "choices" => "unset", "null" => true, "pk" => false, "protected" => false, "private" => false, "alias" => "separator", "public" => false, "dba_mapping" => false];
    $dict['cracked'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "cracked", "public" => false, "dba_mapping" => false];
    $dict['isSecret'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSecret", "public" => false, "dba_mapping" => false];
    $dict['hexSalt'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isHexSalt", "public" => false, "dba_mapping" => false];
    $dict['isSalted'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isSalted", "public" => false, "dba_mapping" => false];
    $dict['accessGroupId'] = ['read_only' => false, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "accessGroupId", "public" => false, "dba_mapping" => false];
    $dict['notes'] = ['read_only' => false, "type" => "str(65535)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "notes", "public" => false, "dba_mapping" => false];
    $dict['brainId'] = ['read_only' => true, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "useBrain", "public" => false, "dba_mapping" => false];
    $dict['brainFeatures'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "brainFeatures", "public" => false, "dba_mapping" => false];
    $dict['isArchived'] = ['read_only' => false, "type" => "bool", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "isArchived", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "hashlistId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->hashlistId;
  }

  public function getId(): ?int {
    return $this->hashlistId;
  }

  public function setId($id): void {
    $this->hashlistId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getHashlistName(): ?string {
    return $this->hashlistName;
  }

  public function setHashlistName(?string $hashlistName): void {
    $this->hashlistName = $hashlistName;
  }

  public function getFormat(): ?int {
    return $this->format;
  }

  public function setFormat(?int $format): void {
    $this->format = $format;
  }

  public function getHashTypeId(): ?int {
    return $this->hashTypeId;
  }

  public function setHashTypeId(?int $hashTypeId): void {
    $this->hashTypeId = $hashTypeId;
  }

  public function getHashCount(): ?int {
    return $this->hashCount;
  }

  public function setHashCount(?int $hashCount): void {
    $this->hashCount = $hashCount;
  }

  public function getSaltSeparator(): ?string {
    return $this->saltSeparator;
  }

  public function setSaltSeparator(?string $saltSeparator): void {
    $this->saltSeparator = $saltSeparator;
  }

  public function getCracked(): ?int {
    return $this->cracked;
  }

  public function setCracked(?int $cracked): void {
    $this->cracked = $cracked;
  }

  public function getIsSecret(): ?int {
    return $this->isSecret;
  }

  public function setIsSecret(?int $isSecret): void {
    $this->isSecret = $isSecret;
  }

  public function getHexSalt(): ?int {
    return $this->hexSalt;
  }

  public function setHexSalt(?int $hexSalt): void {
    $this->hexSalt = $hexSalt;
  }

  public function getIsSalted(): ?int {
    return $this->isSalted;
  }

  public function setIsSalted(?int $isSalted): void {
    $this->isSalted = $isSalted;
  }

  public function getAccessGroupId(): ?int {
    return $this->accessGroupId;
  }

  public function setAccessGroupId(?int $accessGroupId): void {
    $this->accessGroupId = $accessGroupId;
  }

  public function getNotes(): ?string {
    return $this->notes;
  }

  public function setNotes(?string $notes): void {
    $this->notes = $notes;
  }

  public function getBrainId(): ?int {
    return $this->brainId;
  }

  public function setBrainId(?int $brainId): void {
    $this->brainId = $brainId;
  }

  public function getBrainFeatures(): ?int {
    return $this->brainFeatures;
  }

  public function setBrainFeatures(?int $brainFeatures): void {
    $this->brainFeatures = $brainFeatures;
  }

  public function getIsArchived(): ?int {
    return $this->isArchived;
  }

  public function setIsArchived(?int $isArchived): void {
    $this->isArchived = $isArchived;
  }

  public const HASHLIST_ID = "hashlistId";
  public const HASHLIST_NAME = "hashlistName";
  public const FORMAT = "format";
  public const HASH_TYPE_ID = "hashTypeId";
  public const HASH_COUNT = "hashCount";
  public const SALT_SEPARATOR = "saltSeparator";
  public const CRACKED = "cracked";
  public const IS_SECRET = "isSecret";
  public const HEX_SALT = "hexSalt";
  public const IS_SALTED = "isSalted";
  public const ACCESS_GROUP_ID = "accessGroupId";
  public const NOTES = "notes";
  public const BRAIN_ID = "brainId";
  public const BRAIN_FEATURES = "brainFeatures";
  public const IS_ARCHIVED = "isArchived";

  public const PERM_CREATE = "permHashlistCreate";
  public const PERM_READ = "permHashlistRead";
  public const PERM_UPDATE = "permHashlistUpdate";
  public const PERM_DELETE = "permHashlistDelete";
}
