<?php

namespace Hashtopolis\inc\defines;

class DPretaskAction {
  public const SET_PRIORITY      = "setPriority";
  public const SET_PRIORITY_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const SET_MAX_AGENTS      = "setMaxAgents";
  public const SET_MAX_AGENTS_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const DELETE_PRETASK      = "deletePretask";
  public const DELETE_PRETASK_PERM = DAccessControl::CREATE_PRETASK_ACCESS;

  public const RENAME_PRETASK      = "renamePretask";
  public const RENAME_PRETASK_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const SET_TIME      = "setTime";
  public const SET_TIME_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const SET_COLOR      = "setColor";
  public const SET_COLOR_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const SET_CPU_TASK      = "setCpuTask";
  public const SET_CPU_TASK_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const SET_SMALL_TASK      = "setSmallTask";
  public const SET_SMALL_TASK_PERM = DAccessControl::MANAGE_PRETASK_ACCESS;

  public const CREATE_TASK      = "createTask";
  public const CREATE_TASK_PERM = DAccessControl::CREATE_PRETASK_ACCESS;

  public const CHANGE_ATTACK      = "changeAttack";
  public const CHANGE_ATTACK_PERM = DAccessControl::CREATE_PRETASK_ACCESS;
}
