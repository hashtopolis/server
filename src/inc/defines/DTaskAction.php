<?php

namespace Hashtopolis\inc\defines;

class DTaskAction {
  public const SET_BENCHMARK      = "setBenchmark";
  public const SET_BENCHMARK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_SMALL_TASK      = "setSmallTask";
  public const SET_SMALL_TASK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_CPU_TASK      = "setCpuTask";
  public const SET_CPU_TASK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const ABORT_CHUNK      = "abortChunk";
  public const ABORT_CHUNK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const RESET_CHUNK      = "resetChunk";
  public const RESET_CHUNK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const PURGE_TASK      = "purgeTask";
  public const PURGE_TASK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_COLOR      = "setColor";
  public const SET_COLOR_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_TIME      = "setTime";
  public const SET_TIME_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const RENAME_TASK      = "renameTask";
  public const RENAME_TASK_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const DELETE_FINISHED      = "deleteFinished";
  public const DELETE_FINISHED_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const DELETE_TASK      = "deleteTask";
  public const DELETE_TASK_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const SET_PRIORITY      = "setPriority";
  public const SET_PRIORITY_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_MAX_AGENTS      = "setMaxAgents";
  public const SET_MAX_AGENTS_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_TOP_PRIORITY      = "setTopPriority";
  public const SET_TOP_PRIORITY_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const CREATE_TASK      = "createTask";
  public const CREATE_TASK_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const DELETE_SUPERTASK      = "deleteSupertask";
  public const DELETE_SUPERTASK_PERM = DAccessControl::CREATE_SUPERTASK_ACCESS;

  public const SET_SUPERTASK_PRIORITY      = "setSupertaskPriority";
  public const SET_SUPERTASK_PRIORITY_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_SUPERTASK_MAX_AGENTS      = "setSupertaskMaxAgents";
  public const SET_SUPERTASK_MAX_AGENTS_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_SUPERTASK_TOP_PRIORITY      = "setSupertaskTopPriority";
  public const SET_SUPERTASK_TOP_PRIORITY_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const ARCHIVE_TASK      = "archiveTask";
  public const ARCHIVE_TASK_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const ARCHIVE_SUPERTASK      = "archiveSupertask";
  public const ARCHIVE_SUPERTASK_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const CHANGE_ATTACK      = "changeAttack";
  public const CHANGE_ATTACK_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const DELETE_ARCHIVED      = "deleteArchived";
  public const DELETE_ARCHIVED_PERM = DAccessControl::CREATE_TASK_ACCESS;

  public const EDIT_NOTES      = "editNotes";
  public const EDIT_NOTES_PERM = DAccessControl::MANAGE_TASK_ACCESS;

  public const SET_STATUS_TIMER      = "setStatusTimer";
  public const SET_STATUS_TIMER_PERM = DAccessControl::MANAGE_TASK_ACCESS;
}
