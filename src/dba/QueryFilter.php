<?php

namespace Hashtopolis\dba;

class QueryFilter extends Filter {
  private string $key;
  private mixed $value;
  private string $operator;

  private ?AbstractModelFactory $overrideFactory;

  public function __construct(string $key, mixed $value, string $operator, ?AbstractModelFactory $overrideFactory = null) {
    $this->key = $key;
    $this->value = $value;
    $this->operator = $operator;
    $this->overrideFactory = $overrideFactory;
  }

  public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string {
    if ($this->overrideFactory != null) {
      $factory = $this->overrideFactory;
    }
    $table = "";
    if ($includeTable) {
      $table = $factory->getMappedModelTable() . ".";
    }

    if ($this->value === null) {
      if ($this->operator == '<>') {
        return $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key) . " IS NOT NULL ";
      }
      return $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key) . " IS NULL ";
    }
    return $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key) . $this->operator . "?";
  }

  public function getKey(): string {
    return $this->key;
  }

  public function getOperator(): string {
    return $this->operator;
  }

  public function getValue(): mixed {
    if ($this->value === null) {
      return null;
    }
    return $this->value;
  }

  public function getHasValue(): bool {
    if ($this->value === null) {
      return false;
    }
    return true;
  }
}
