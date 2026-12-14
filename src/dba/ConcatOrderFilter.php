<?php

namespace Hashtopolis\dba;

class ConcatOrderFilter extends Order {
  /**
   * @var ConcatColumn[] $columns
   */
  private array $columns;
  private string $type;

  /**
   * @param ConcatColumn[] $columns
   * @param string $type
   */
  public function __construct(array $columns, string $type) {
    $this->columns = $columns;
    $this->type = $type;
  }

  public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string {
    $mapped_columns = [];
    foreach ($this->columns as $column) {
      $mapped_columns[] = AbstractModelFactory::getMappedModelKey($column->getFactory()->getNullObject(), $column->getValue());
    }
    return "CONCAT(" . implode(", ", $mapped_columns) . ") " . $this->type;
  }
}
