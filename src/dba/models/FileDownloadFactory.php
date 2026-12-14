<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<FileDownload>
 */
class FileDownloadFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "FileDownload";
  }

  public function getModelTable(): string {
    return "FileDownload";
  }

  public function isMapping(): bool {
    return false;
  }

  public function isCachable(): bool {
    return false;
  }

  public function getCacheValidTime(): int {
    return -1;
  }

  /**
   * @return FileDownload
   */
  public function getNullObject(): FileDownload {
    return new FileDownload(-1, null, null, null);
  }

  /**
   * @param array $dict
   * @return FileDownload
   */
  public function createObjectFromDict(array $dict): FileDownload {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new FileDownload($dict['filedownloadid'], $dict['time'], $dict['fileid'], $dict['status']);
  }
}
