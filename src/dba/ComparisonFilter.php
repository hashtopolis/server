<?php

namespace Hashtopolis\dba;

class ComparisonFilter extends Filter {
  private string $key1;
  private string $key2;
  private string $operator;

  private ?AbstractModelFactory $overrideFactory;

  public function __construct(string $key1, string $key2, string $operator, ?AbstractModelFactory $overrideFactory = null) {
    $this->key1 = $key1;
    $this->key2 = $key2;
    $this->operator = $operator;
    $this->overrideFactory = $overrideFactory;
  }

  /**
   * @param AbstractModelFactory $factory
   * @param bool $includeTable
   * @return string
   */
  public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string {
    if ($this->overrideFactory != null) {
      $factory = $this->overrideFactory;
    }
    $table = "";
    if ($includeTable) {
      $table = $factory->getMappedModelTable() . ".";
    }

    return $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key1) . $this->operator . $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->key2);
  }

  public function getValue(): null {
    return null;
  }

  public function getHasValue(): bool {
    return false;
  }
}
