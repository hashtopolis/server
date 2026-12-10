<?php

namespace Hashtopolis\dba\models;

use Hashtopolis\dba\AbstractModelFactory;

/**
 * @extends AbstractModelFactory<Chunk>
 */
class ChunkFactory extends AbstractModelFactory {
  public function getModelName(): string {
    return "Chunk";
  }

  public function getModelTable(): string {
    return "Chunk";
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
   * @return Chunk
   */
  public function getNullObject(): Chunk {
    return new Chunk(-1, null, null, null, null, null, null, null, null, null, null, null);
  }

  /**
   * @param array $dict
   * @return Chunk
   */
  public function createObjectFromDict(array $dict): Chunk {
    $conv = [];
    foreach ($dict as $key => $val) {
      $conv[strtolower($key)] = $val;
    }
    $dict = $conv;
    return new Chunk($dict['chunkid'], $dict['taskid'], $dict['skip'], $dict['length'], $dict['agentid'], $dict['dispatchtime'], $dict['solvetime'], $dict['checkpoint'], $dict['progress'], $dict['state'], $dict['cracked'], $dict['speed']);
  }
}
