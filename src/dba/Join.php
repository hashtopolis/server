<?php

namespace Hashtopolis\dba;

abstract class Join {
  abstract public function getOtherFactory(): AbstractModelFactory;

  abstract public function getOverrideOwnFactory(): ?AbstractModelFactory;

  abstract public function getMatch1(): string;

  abstract public function getMatch2(): string;

  /**
   * @return string
   */
  abstract public function getJoinType(): string;

  /**
   * @return QueryFilter[] array of QueryFilters that have to be performed on the join
   */
  abstract public function getQueryFilters(): array;
}
