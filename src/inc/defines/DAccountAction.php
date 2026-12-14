<?php

namespace Hashtopolis\inc\defines;

class DAccountAction {
  public const SET_EMAIL      = "setEmail";
  public const SET_EMAIL_PERM = DAccessControl::LOGIN_ACCESS;

  public const UPDATE_LIFETIME      = "updateLifetime";
  public const UPDATE_LIFETIME_PERM = DAccessControl::LOGIN_ACCESS;

  public const CHANGE_PASSWORD      = "changePassword";
  public const CHANGE_PASSWORD_PERM = DAccessControl::LOGIN_ACCESS;
}
