<?php

namespace Hashtopolis\dba;

class MassUpdateSet {
  private mixed $matchValue;
  private mixed $updateValue;

  public function __construct(mixed $matchValue, mixed $updateValue) {
    $this->matchValue = $matchValue;
    $this->updateValue = $updateValue;
  }

  public function getMatchValue(): mixed {
    return $this->matchValue;
  }

  public function getUpdateValue(): mixed {
    return $this->updateValue;
  }

  public function getMassQuery($key): string {
    return "WHEN " . $key . " = ? THEN ? ";
  }
}
