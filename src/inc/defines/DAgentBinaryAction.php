<?php

namespace Hashtopolis\inc\defines;

// TODO: this needs to be removed when we drop automatic download
define("HTP_AGENT_ARCHIVE", 'https://archive.hashtopolis.org/agent/');

class DAgentBinaryAction {
  public const NEW_BINARY      = "newBinary";
  public const NEW_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const EDIT_BINARY      = "editBinary";
  public const EDIT_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const DELETE_BINARY      = "deleteBinary";
  public const DELETE_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const UPGRADE_BINARY      = "upgradeBinary";
  public const UPGRADE_BINARY_PERM = DAccessControl::CRACKER_BINARY_ACCESS;

  public const CHECK_UPDATE      = "checkUpdate";
  public const CHECK_UPDATE_PERM = DAccessControl::CRACKER_BINARY_ACCESS;
}
