<?php

namespace Hashtopolis\inc\defines;

class USectionUser extends UApi {
  public const LIST_USERS           = "listUsers";
  public const GET_USER             = "getUser";
  public const CREATE_USER          = "createUser";
  public const DISABLE_USER         = "disableUser";
  public const ENABLE_USER          = "enableUser";
  public const SET_USER_PASSWORD    = "setUserPassword";
  public const SET_USER_RIGHT_GROUP = "setUserRightGroup";

  public function describe($constant): string {
    return match ($constant) {
      USectionUser::LIST_USERS => "List all users",
      USectionUser::GET_USER => "Get details of a user",
      USectionUser::CREATE_USER => "Create new users",
      USectionUser::DISABLE_USER => "Disable a user account",
      USectionUser::ENABLE_USER => "Enable a user account",
      USectionUser::SET_USER_PASSWORD => "Set a user's password",
      USectionUser::SET_USER_RIGHT_GROUP => "Change the permission group for a user",
      default => "__" . $constant . "__",
    };
  }
}
