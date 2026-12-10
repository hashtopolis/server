<?php

namespace Hashtopolis\dba;

abstract class Limit {
  abstract public function getQueryString(): string;
}
