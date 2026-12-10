<?php

namespace Hashtopolis\inc\agent;

abstract class PQuery { // include only generalized query values
  public const QUERY  = "query";
  public const ACTION = "action";
  public const TOKEN  = "token";

  /**
   * This function checks if all required values are given in the query
   *
   * @param $QUERY array the given query
   * @return bool true on valid, false if not
   */
  abstract public static function isValid(array $QUERY): bool;
}
