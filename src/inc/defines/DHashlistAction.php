<?php

namespace Hashtopolis\inc\defines;

class DHashlistAction {
  public const APPLY_PRECONFIGURED_TASKS      = "applyPreconfiguredTasks";
  public const APPLY_PRECONFIGURED_TASKS_PERM = DAccessControl::RUN_TASK_ACCESS;

  public const CREATE_WORDLIST      = "createWordlist";
  public const CREATE_WORDLIST_PERM = DAccessControl::ADD_FILE_ACCESS;

  public const SET_SECRET      = "setSecret";
  public const SET_SECRET_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const SET_ARCHIVED      = "setArchived";
  public const SET_ARCHIVED_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const RENAME_HASHLIST      = "renameHashlist";
  public const RENAME_HASHLIST_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const PROCESS_ZAP      = "processZap";
  public const PROCESS_ZAP_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const EXPORT_HASHLIST      = "exportHashlist";
  public const EXPORT_HASHLIST_PERM = DAccessControl::ADD_FILE_ACCESS;

  public const ZAP_HASHLIST      = "zapHashlist";
  public const ZAP_HASHLIST_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const DELETE_HASHLIST      = "deleteHashlist";
  public const DELETE_HASHLIST_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const CREATE_HASHLIST      = "createHashlist";
  public const CREATE_HASHLIST_PERM = DAccessControl::CREATE_HASHLIST_ACCESS;

  public const CREATE_SUPERHASHLIST      = "createSuperhashlist";
  public const CREATE_SUPERHASHLIST_PERM = DAccessControl::CREATE_SUPERHASHLIST_ACCESS;

  public const CREATE_LEFTLIST      = "createLeftlist";
  public const CREATE_LEFTLIST_PERM = DAccessControl::ADD_FILE_ACCESS;

  public const EDIT_NOTES      = "editNotes";
  public const EDIT_NOTES_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;

  public const SET_ACCESS_GROUP      = "setAccessGroup";
  public const SET_ACCESS_GROUP_PERM = DAccessControl::MANAGE_HASHLIST_ACCESS;
}
