<?php

namespace Hashtopolis\inc\defines;

class DSupertaskAction {
  public const DELETE_SUPERTASK      = "deleteSupertask";
  public const DELETE_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const CREATE_SUPERTASK      = "createSupertask";
  public const CREATE_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const APPLY_SUPERTASK      = "applySupertask";
  public const APPLY_SUPERTASK_PERM = DAccessControl::RUN_TASK_ACCESS;

  public const IMPORT_SUPERTASK      = "importSupertask";
  public const IMPORT_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const BULK_SUPERTASK      = "bulkSupertaskCreation";
  public const BULK_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const REMOVE_PRETASK_FROM_SUPERTASK      = "removePretaskFromSupertask";
  public const REMOVE_PRETASK_FROM_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const ADD_PRETASK_TO_SUPERTASK      = "addPretaskToSupertask";
  public const ADD_PRETASK_TO_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;
}
