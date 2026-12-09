<?php

namespace Hashtopolis\inc\defines;

class DAccessGroupAction {
  public const CREATE_GROUP      = "createGroup";
  public const CREATE_GROUP_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const DELETE_GROUP      = "deleteGroup";
  public const DELETE_GROUP_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const REMOVE_USER      = "removeUser";
  public const REMOVE_USER_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const REMOVE_AGENT      = "removeAgent";
  public const REMOVE_AGENT_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const ADD_USER      = "addUser";
  public const ADD_USER_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;

  public const ADD_AGENT      = "addAgent";
  public const ADD_AGENT_PERM = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;
}
