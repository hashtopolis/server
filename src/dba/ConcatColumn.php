<?php

namespace Hashtopolis\dba;

class ConcatColumn {
  private string $value;
  private AbstractModelFactory $factory;

  public function __construct($value, $factory)
  {
    $this->value = $value;
    $this->factory = $factory;
  }

  public function getValue(): string {
    return $this->value;
  }

  public function getFactory(): AbstractModelFactory {
    return $this->factory;
  }
}
