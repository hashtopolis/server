<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<FileDelete>
 */
class FileDeleteFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "FileDelete";
  }

  public function getModelTable(): string {
    return "FileDelete";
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
   * @return FileDelete
   */
  public function getNullObject(): FileDelete {
    return new FileDelete(-1, null, null);
  }

  /**
   * @param array $dict
   * @return FileDelete
   */
  public function createObjectFromDict(array $dict): FileDelete {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new FileDelete($dict['filedeleteid'], $dict['filename'], $dict['time']);
  }
}
