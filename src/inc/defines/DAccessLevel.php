<?php

namespace Hashtopolis\inc\defines;

// access levels for user groups
class DAccessLevel {
  // if you change any of them here, you need to check if this is consistent with the database
  public const VIEW_ONLY     = 1;
  public const READ_ONLY     = 5;
  public const USER          = 20;
  public const SUPERUSER     = 30;
  public const ADMINISTRATOR = 50;
}
