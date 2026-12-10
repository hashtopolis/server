<?php

namespace Hashtopolis\inc\defines;

class DUserAction {
  public const DELETE_USER      = "deleteUser";
  public const DELETE_USER_PERM = DAccessControl::USER_CONFIG_ACCESS;

  public const ENABLE_USER      = "enableUser";
  public const ENABLE_USER_PERM = DAccessControl::USER_CONFIG_ACCESS;

  public const DISABLE_USER      = "disableUser";
  public const DISABLE_USER_PERM = DAccessControl::USER_CONFIG_ACCESS;

  public const SET_RIGHTS      = "setRights";
  public const SET_RIGHTS_PERM = DAccessControl::USER_CONFIG_ACCESS;

  public const SET_PASSWORD      = "setPassword";
  public const SET_PASSWORD_PERM = DAccessControl::USER_CONFIG_ACCESS;

  public const CREATE_USER      = "createUser";
  public const CREATE_USER_PERM = DAccessControl::USER_CONFIG_ACCESS;
}
