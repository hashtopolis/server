<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Preprocessor>
 */
class PreprocessorFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Preprocessor";
  }

  public function getModelTable(): string {
    return "Preprocessor";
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
   * @return Preprocessor
   */
  public function getNullObject(): Preprocessor {
    return new Preprocessor(-1, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Preprocessor
   */
  public function createObjectFromDict(array $dict): Preprocessor {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Preprocessor($dict['preprocessorid'], $dict['name'], $dict['url'], $dict['binaryname'], $dict['keyspacecommand'], $dict['skipcommand'], $dict['limitcommand']);
  }
}
