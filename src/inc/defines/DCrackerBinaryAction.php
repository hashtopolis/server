<?php

namespace Hashtopolis\inc\defines;

class DCrackerBinaryAction {
  public const DELETE_BINARY_TYPE      = "deleteBinaryType";
  public const DELETE_BINARY_TYPE_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const DELETE_BINARY      = "deleteBinary";
  public const DELETE_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const CREATE_BINARY_TYPE      = "createBinaryType";
  public const CREATE_BINARY_TYPE_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const CREATE_BINARY      = "createBinary";
  public const CREATE_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const EDIT_BINARY      = "editBinary";
  public const EDIT_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;
}
