<?php

namespace Hashtopolis\dba;

class UpdateSet {
  private string $key;
  private mixed $value;

  public function __construct(string $key, mixed $value) {
    $this->key = $key;
    $this->value = $value;
  }

  public function getQuery(AbstractModelFactory $factory, bool $includeTable = false): string {
    $table = "";
    if ($includeTable) {
      $table = $factory->getMappedModelTable() . ".";
    }

    return $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key) . "=?";
  }

  public function getKey(): string {
    return $this->key;
  }

  public function getValue(): mixed {
    return $this->value;
  }
}
