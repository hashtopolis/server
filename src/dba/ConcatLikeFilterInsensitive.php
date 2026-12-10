<?php

namespace Hashtopolis\dba;

class ConcatLikeFilterInsensitive extends Filter {
  private string $value;

  /**
   * @var ConcatColumn[] $columns
   */
  private array $columns;

  public function __construct($columns, $value) {
    $this->columns = $columns;
    $this->value = $value;
  }

  public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string {
    $mapped_columns = [];
    foreach ($this->columns as $column) {
      $columnFactory = $column->getFactory();
      $mapped_columns[] = $columnFactory->getMappedModelTable() . "." . AbstractModelFactory::getMappedModelKey($columnFactory->getNullObject(), $column->getValue());
    }
    return "LOWER(" . "CONCAT(" . implode(", ", $mapped_columns) . ")" . ") LIKE LOWER(?)";
  }

  public function getValue(): string {
    return $this->value;
  }

  public function getHasValue(): bool {
    return true;
  }
}
