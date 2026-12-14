<?php

namespace Hashtopolis\inc\defines;

class DPreprocessorAction {
  public const DELETE_PREPROCESSOR      = "deletePreprocessor";
  public const DELETE_PREPROCESSOR_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const ADD_PREPROCESSOR      = "addPreprocessor";
  public const ADD_PREPROCESSOR_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const EDIT_PREPROCESSOR      = "editPreprocessor";
  public const EDIT_PREPROCESSOR_PERM = DAccessControl::SERVER_CONFIG_ACCESS;
}
