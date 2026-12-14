<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModel;

class FileDownload extends AbstractModel {
  private ?int $fileDownloadId;
  private ?int $time;
  private ?int $fileId;
  private ?int $status;

  public function __construct(?int $fileDownloadId, ?int $time, ?int $fileId, ?int $status) {
    $this->fileDownloadId = $fileDownloadId;
    $this->time = $time;
    $this->fileId = $fileId;
    $this->status = $status;
  }

  public function getKeyValueDict(): array {
    $dict = array();
    $dict['fileDownloadId'] = $this->fileDownloadId;
    $dict['time'] = $this->time;
    $dict['fileId'] = $this->fileId;
    $dict['status'] = $this->status;

    return $dict;
  }

  public static function getFeatures(): array {
    $dict = array();
    $dict['fileDownloadId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => true, "protected" => true, "private" => false, "alias" => "fileDownloadId", "public" => false, "dba_mapping" => false];
    $dict['time'] = ['read_only' => true, "type" => "int64", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "time", "public" => false, "dba_mapping" => false];
    $dict['fileId'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => "unset", "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "fileId", "public" => false, "dba_mapping" => false];
    $dict['status'] = ['read_only' => true, "type" => "int", "subtype" => "unset", "choices" => [-100 => "Deleted", -1 => "Failed", 0 => "Pending", 1 => "Done", ], "null" => false, "pk" => false, "protected" => true, "private" => false, "alias" => "status", "public" => false, "dba_mapping" => false];

    return $dict;
  }

  public function getPrimaryKey(): string {
    return "fileDownloadId";
  }

  public function getPrimaryKeyValue(): ?int {
    return $this->fileDownloadId;
  }

  public function getId(): ?int {
    return $this->fileDownloadId;
  }

  public function setId($id): void {
    $this->fileDownloadId = $id;
  }

  /**
   * Used to serialize the data contained in the model
   * @return array
   */
  public function expose(): array {
    return get_object_vars($this);
  }

  public function getTime(): ?int {
    return $this->time;
  }

  public function setTime(?int $time): void {
    $this->time = $time;
  }

  public function getFileId(): ?int {
    return $this->fileId;
  }

  public function setFileId(?int $fileId): void {
    $this->fileId = $fileId;
  }

  public function getStatus(): ?int {
    return $this->status;
  }

  public function setStatus(?int $status): void {
    $this->status = $status;
  }

  public const FILE_DOWNLOAD_ID = "fileDownloadId";
  public const TIME = "time";
  public const FILE_ID = "fileId";
  public const STATUS = "status";

  public const PERM_CREATE = "permFileDownloadCreate";
  public const PERM_READ = "permFileDownloadRead";
  public const PERM_UPDATE = "permFileDownloadUpdate";
  public const PERM_DELETE = "permFileDownloadDelete";
}
