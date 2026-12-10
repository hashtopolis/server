<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<File>
 */
class FileFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "File";
  }

  public function getModelTable(): string {
    return "File";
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
   * @return File
   */
  public function getNullObject(): File {
    return new File(-1, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return File
   */
  public function createObjectFromDict(array $dict): File {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new File($dict['fileid'], $dict['filename'], $dict['size'], $dict['issecret'], $dict['filetype'], $dict['accessgroupid'], $dict['linecount'], $dict['checksum']);
  }
}
