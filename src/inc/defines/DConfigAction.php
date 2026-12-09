<?php

namespace Hashtopolis\inc\defines;

class DConfigAction {
  public const UPDATE_CONFIG      = "updateConfig";
  public const UPDATE_CONFIG_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const REBUILD_CACHE      = "rebuildCache";
  public const REBUILD_CACHE_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const RESCAN_FILES      = "rescanFiles";
  public const RESCAN_FILES_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const CLEAR_ALL      = "clearAll";
  public const CLEAR_ALL_PERM = DAccessControl::SERVER_CONFIG_ACCESS;
}
