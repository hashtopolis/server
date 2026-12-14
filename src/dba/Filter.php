<?php

namespace Hashtopolis\dba;

abstract class Filter {
  /**
   * @param AbstractModelFactory $factory
   * @param bool $includeTable
   * @return string
   */
  abstract public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string;

  abstract public function getValue();

  abstract public function getHasValue();
}
