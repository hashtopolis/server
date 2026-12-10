<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<FilePretask>
 */
class FilePretaskFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "FilePretask";
  }

  public function getModelTable(): string {
    return "FilePretask";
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
   * @return FilePretask
   */
  public function getNullObject(): FilePretask {
    return new FilePretask(-1, null, null);
  }

  /**
   * @param array $dict
   * @return FilePretask
   */
  public function createObjectFromDict(array $dict): FilePretask {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new FilePretask($dict['filepretaskid'], $dict['fileid'], $dict['pretaskid']);
  }
}
