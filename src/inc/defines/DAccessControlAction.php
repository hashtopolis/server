<?php

namespace Hashtopolis\inc\defines;

class DAccessControlAction {
  public const CREATE_GROUP      = "createGroup";
  public const CREATE_GROUP_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const DELETE_GROUP      = "deleteGroup";
  public const DELETE_GROUP_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const EDIT      = "edit";
  public const EDIT_PERM = DAccessControl::USER_CONFIG_ACCESS;
}
