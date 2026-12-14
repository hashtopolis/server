<?php

namespace Hashtopolis\dba;

abstract class AbstractModel {
  /**
   * Returns a dict with all keys and associated values for this array
   * This is used for update queries.
   */
  abstract public function getKeyValueDict();

  /**
   * This function should return the primary key of the used object.
   */
  abstract public function getPrimaryKey();

  /**
   * This function should return the value of the primary key of the used object
   */
  abstract public function getPrimaryKeyValue();

  /**
   * This function is used to set the id to the real database value
   * @param $id string
   * @return void
   */
  abstract public function setId(string $id): void;

  /**
   * this function returns the models id
   */
  abstract public function getId();

  /**
   * The function is used to retrieve information about the attributes of the model
   */
  abstract public static function getFeatures();
}
