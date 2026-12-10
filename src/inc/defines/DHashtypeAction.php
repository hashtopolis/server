<?php

namespace Hashtopolis\inc\defines;

class DHashtypeAction {
  public const DELETE_HASHTYPE      = "deleteHashtype";
  public const DELETE_HASHTYPE_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const ADD_HASHTYPE      = "addHashtype";
  public const ADD_HASHTYPE_PERM = DAccessControl::SERVER_CONFIG_ACCESS;
}
