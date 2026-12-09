<?php

namespace Hashtopolis\inc\defines;

class DFileAction {
  public const DELETE_FILE      = "deleteFile";
  public const DELETE_FILE_PERM = DAccessControl::ADD_FILE_ACCESS;

  public const SET_SECRET      = "setSecret";
  public const SET_SECRET_PERM = DAccessControl::MANAGE_FILE_ACCESS;

  public const ADD_FILE      = "addFile";
  public const ADD_FILE_PERM = DAccessControl::ADD_FILE_ACCESS;

  public const EDIT_FILE      = "editFile";
  public const EDIT_FILE_PERM = DAccessControl::MANAGE_FILE_ACCESS;

  public const COUNT_FILE_LINES      = "countFileLines";
  public const COUNT_FILE_LINES_PERM = DAccessControl::MANAGE_FILE_ACCESS;
}
