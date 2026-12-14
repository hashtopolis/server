<?php

namespace Hashtopolis\inc\defines;

class DViewControl {
  public const ABOUT_VIEW_PERM          = DAccessControl::PUBLIC_ACCESS;
  public const ACCESS_VIEW_PERM         = DAccessControl::USER_CONFIG_ACCESS;
  public const ACCOUNT_VIEW_PERM        = DAccessControl::LOGIN_ACCESS;
  public const AGENTS_VIEW_PERM         = DAccessControl::VIEW_AGENT_ACCESS;
  public const BINARIES_VIEW_PERM       = DAccessControl::SERVER_CONFIG_ACCESS;
  public const CHUNKS_VIEW_PERM         = DAccessControl::VIEW_TASK_ACCESS;
  public const CONFIG_VIEW_PERM         = DAccessControl::SERVER_CONFIG_ACCESS;
  public const CRACKERS_VIEW_PERM       = DAccessControl::CRACKER_BINARY_ACCESS;
  public const FILES_VIEW_PERM          = DAccessControl::VIEW_FILE_ACCESS;
  public const FORGOT_VIEW_PERM         = DAccessControl::PUBLIC_ACCESS;
  public const GETFILE_VIEW_PERM        = DAccessControl::PUBLIC_ACCESS;
  public const GETHASHLIST_VIEW_PERM    = DAccessControl::PUBLIC_ACCESS;
  public const GROUPS_VIEW_PERM         = DAccessControl::MANAGE_ACCESS_GROUP_ACCESS;
  public const HASHES_VIEW_PERM         = DAccessControl::VIEW_HASHES_ACCESS;
  public const HASHLISTS_VIEW_PERM      = DAccessControl::VIEW_HASHLIST_ACCESS;
  public const HASHTYPES_VIEW_PERM      = DAccessControl::SERVER_CONFIG_ACCESS;
  public const HELP_VIEW_PERM           = DAccessControl::PUBLIC_ACCESS;
  public const INDEX_VIEW_PERM          = DAccessControl::PUBLIC_ACCESS;
  public const LOG_VIEW_PERM            = DAccessControl::PUBLIC_ACCESS;
  public const LOGIN_VIEW_PERM          = DAccessControl::PUBLIC_ACCESS;
  public const LOGOUT_VIEW_PERM         = DAccessControl::LOGIN_ACCESS;
  public const NOTIFICATIONS_VIEW_PERM  = DAccessControl::LOGIN_ACCESS;
  public const PRETASKS_VIEW_PERM       = DAccessControl::VIEW_PRETASK_ACCESS;
  public const SEARCH_VIEW_PERM         = DAccessControl::VIEW_HASHES_ACCESS;
  public const SUPERHASHLISTS_VIEW_PERM = DAccessControl::VIEW_HASHLIST_ACCESS;
  public const SUPERTASKS_VIEW_PERM     = DAccessControl::VIEW_SUPERTASK_ACCESS;
  public const TASKS_VIEW_PERM          = DAccessControl::VIEW_TASK_ACCESS;
  public const USERS_VIEW_PERM          = DAccessControl::USER_CONFIG_ACCESS;
  public const API_VIEW_PERM            = DAccessControl::USER_CONFIG_ACCESS;
  public const HEALTH_VIEW_PERM         = DAccessControl::SERVER_CONFIG_ACCESS;
  public const PREPROCESSORS_VIEW_PERM  = DAccessControl::SERVER_CONFIG_ACCESS;
}
