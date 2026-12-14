<?php

namespace Hashtopolis\inc\defines;

class DNotificationAction {
  public const CREATE_NOTIFICATION      = "createNotification";
  public const CREATE_NOTIFICATION_PERM = DAccessControl::LOGIN_ACCESS;

  public const SET_ACTIVE      = "setActive";
  public const SET_ACTIVE_PERM = DAccessControl::LOGIN_ACCESS;

  public const DELETE_NOTIFICATION      = "deleteNotification";
  public const DELETE_NOTIFICATION_PERM = DAccessControl::LOGIN_ACCESS;
}
