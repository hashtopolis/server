<?php

namespace Hashtopolis\inc\defines;

class DAgentAction {
  public const CLEAR_ERRORS      = "clearErrors";
  public const CLEAR_ERRORS_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const RENAME_AGENT      = "renameAgent";
  public const RENAME_AGENT_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const SET_OWNER      = "setOwner";
  public const SET_OWNER_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const SET_TRUSTED      = "setTrusted";
  public const SET_TRUSTED_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const SET_IGNORE      = "setIgnore";
  public const SET_IGNORE_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const SET_PARAMETERS      = "setParameters";
  public const SET_PARAMETERS_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const SET_ACTIVE      = "setActive";
  public const SET_ACTIVE_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const DELETE_AGENT      = "deleteAgent";
  public const DELETE_AGENT_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const ASSIGN_AGENT      = "assignAgent";
  public const ASSIGN_AGENT_PERM = DAccessControl::MANAGE_AGENT_ACCESS;

  public const CREATE_VOUCHER      = "createVoucher";
  public const CREATE_VOUCHER_PERM = DAccessControl::CREATE_AGENT_ACCESS;

  public const DELETE_VOUCHER      = "deleteVoucher";
  public const DELETE_VOUCHER_PERM = DAccessControl::CREATE_AGENT_ACCESS;

  public const DOWNLOAD_AGENT      = "downloadAgent";
  public const DOWNLOAD_AGENT_PERM = DAccessControl::CREATE_AGENT_ACCESS;

  public const SET_CPU      = "setCpu";
  public const SET_CPU_PERM = DAccessControl::MANAGE_AGENT_ACCESS;
}
