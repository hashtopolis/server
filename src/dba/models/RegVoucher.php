<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class RegVoucher extends AbstractModel {
  private ?int $regVoucherId;
  private ?string $voucher;
  private ?int $time;

  public function __construct(?int $regVoucherId, ?string $voucher, ?int $time) {
    $this->regVoucherId = $regVoucherId;
    $this->voucher = $voucher;
    $this->time = $time;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['regVoucherId'] = $this->regVoucherId;
    $dict['voucher'] = $this->voucher;
    $dict['time'] = $this->time;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['regVoucherId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "regVoucherId", "public" => false, "dba_mapping" => false];
    $dict['voucher'] = ['read_only' => false, "type" => "str(100)", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => false, "private" => false, "alias" => "voucher", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "regVoucherId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->regVoucherId;
  }

  public function getId(): ?int {
    return $this->regVoucherId;
  }

  public function setId($id): void {
    $this->regVoucherId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getVoucher(): ?string {
    return $this->voucher;
  }

  public function setVoucher(?string $voucher): void {
    $this->voucher = $voucher;
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public const REG_VOUCHER_ID = "regVoucherId";
  public const VOUCHER = "voucher";
  public const TIME = "time";

  public const PERM_CREATE = "permRegVoucherCreate";
  public const PERM_READ = "permRegVoucherRead";
  public const PERM_UPDATE = "permRegVoucherUpdate";
  public const PERM_DELETE = "permRegVoucherDelete";
}
