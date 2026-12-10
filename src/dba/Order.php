<?php

namespace Hashtopolis\dba;

abstract class Order {
  abstract public function getQueryString(AbstractModelFactory $factory, bool $includeTable = false): string;
}
