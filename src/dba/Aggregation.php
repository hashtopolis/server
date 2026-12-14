<?php

namespace Hashtopolis\dba;

use RuntimeException;

class Aggregation {
  private string $column;
  private string $function;

  private ?AbstractModelFactory $overrideFactory;

  public const SUM   = "SUM";
  public const MAX   = "MAX";
  public const MIN   = "MIN";
  public const COUNT = "COUNT";
  public const COUNT_DISTINCT = "COUNT_DISTINCT";

  public function __construct(string $column, string $function, ?AbstractModelFactory $overrideFactory = null) {
    $this->column = $column;
    $this->function = strtoupper($function);
    $this->overrideFactory = $overrideFactory;

    // test for function validity
    if (!in_array($this->function, [Aggregation::SUM, Aggregation::MAX, Aggregation::MIN, Aggregation::COUNT, Aggregation::COUNT_DISTINCT])) {
      throw new RuntimeException("Invalid function for aggregation!");
    }

    // in case an overrideFactory used, check that the column is matching
    if ($this->overrideFactory != null && !in_array($this->column, array_keys($this->overrideFactory->getNullObject()->getKeyValueDict()))) {
      throw new RuntimeException("Provided column for aggregation does not match to overrideFactory!");
    }
  }

  public function getName(): string {
    return strtolower($this->function) . "_" . strtolower($this->column);
  }

  public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string {
    if ($this->overrideFactory != null) {
      $factory = $this->overrideFactory;
    }
    else if (!in_array($this->column, array_keys($factory->getNullObject()->getKeyValueDict()))) {
      throw new RuntimeException("Provided column for aggregation does not match to factory!");
    }

    $table = "";
    if ($includeTable) {
      $table = $factory->getMappedModelTable() . ".";
    }

    $function = $this->function === self::COUNT_DISTINCT ? "COUNT(DISTINCT " : $this->function . "(";
    return $function . $table . AbstractModelFactory::getMappedModelKey($factory->getNullObject(), $this->column) . ") AS " . $this->getName();
  }
}
