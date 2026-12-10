<?php

namespace Hashtopolis\dba;

class JoinFilter extends Join {
  private AbstractModelFactory $otherFactory;

  private string $match1;
  private string $match2;

  private string $otherTableName;

  private ?AbstractModelFactory $overrideOwnFactory;

  private string $joinType;

  /**
   * @var QueryFilter[] array of QueryFilters that have to be performed on the join
   */
  private array $queryFilters;

  // string constants for the join types
  public const INNER = "INNER";
  public const LEFT = "LEFT";
  public const RIGHT = "RIGHT";

  /**
   * @param AbstractModelFactory $otherFactory
   * @param string $matching1
   * @param string $matching2
   * @param ?AbstractModelFactory $overrideOwnFactory
   * @param string $joinType
   * @param array $queryFilters
   */
  public function __construct(AbstractModelFactory $otherFactory, string $matching1, string $matching2, ?AbstractModelFactory $overrideOwnFactory = null, string $joinType = JoinFilter::INNER, array $queryFilters = []) {
    $this->otherFactory = $otherFactory;
    $this->match1 = $matching1;
    $this->match2 = $matching2;
    $this->joinType = $joinType;
    $this->queryFilters = $queryFilters;

    $this->otherTableName = $this->otherFactory->getMappedModelTable();
    $this->overrideOwnFactory = $overrideOwnFactory;
  }

  /**
   * @return AbstractModelFactory
   */
  public function getOtherFactory(): AbstractModelFactory {
    return $this->otherFactory;
  }

  public function getMatch1(): string {
    return $this->match1;
  }

  public function getMatch2(): string {
    return $this->match2;
  }

  public function getOtherTableName(): string {
    return $this->otherTableName;
  }

  public function getJoinType(): string {
    return $this->joinType;
  }

  public function setJoinType($joinType): void {
    $this->joinType = $joinType;
  }

  public function getQueryFilters(): array {
    return $this->queryFilters;
  }

  public function setQueryFilters(array $queryFilters): void {
    $this->queryFilters = $queryFilters;
  }

  public function getOverrideOwnFactory(): ?AbstractModelFactory {
    return $this->overrideOwnFactory;
  }
}
