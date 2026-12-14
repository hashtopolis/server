<?php

namespace Hashtopolis\inc\defines;

class USectionTask extends UApi {
  public const LIST_TASKS    = "listTasks";
  public const GET_TASK      = "getTask";
  public const LIST_SUBTASKS = "listSubtasks";
  public const GET_CHUNK     = "getChunk";
  public const GET_CRACKED   = "getCracked";

  public const CREATE_TASK   = "createTask";
  public const RUN_PRETASK   = "runPretask";
  public const RUN_SUPERTASK = "runSupertask";

  public const SET_TASK_PRIORITY          = "setTaskPriority";
  public const SET_TASK_TOP_PRIORITY      = "setTaskTopPriority";
  public const SET_SUPERTASK_PRIORITY     = "setSupertaskPriority";
  public const SET_SUPERTASK_MAX_AGENTS   = "setSupertaskMaxAgents";
  public const SET_SUPERTASK_TOP_PRIORITY = "setSupertaskTopPriority";
  public const SET_TASK_NAME              = "setTaskName";
  public const SET_TASK_COLOR             = "setTaskColor";
  public const SET_TASK_CPU_ONLY          = "setTaskCpuOnly";
  public const SET_TASK_SMALL             = "setTaskSmall";
  public const SET_TASK_MAX_AGENTS        = "setTaskMaxAgents";
  public const TASK_UNASSIGN_AGENT        = "taskUnassignAgent";
  public const TASK_ASSIGN_AGENT          = "taskAssignAgent";
  public const DELETE_TASK                = "deleteTask";
  public const PURGE_TASK                 = "purgeTask";

  public const SET_SUPERTASK_NAME = "setSupertaskName";
  public const DELETE_SUPERTASK   = "deleteSupertask";

  public const ARCHIVE_TASK      = "archiveTask";
  public const ARCHIVE_SUPERTASK = "archiveSupertask";

  public function describe($constant): string {
    return match ($constant) {
      USectionTask::LIST_TASKS => "List all tasks",
      USectionTask::GET_TASK => "Get details of a task",
      USectionTask::LIST_SUBTASKS => "List subtasks of a running supertask",
      USectionTask::GET_CHUNK => "Get details of a chunk",
      USectionTask::CREATE_TASK => "Create a new task",
      USectionTask::RUN_PRETASK => "Run an existing preconfigured task with a hashlist",
      USectionTask::RUN_SUPERTASK => "Run a configured supertask with a hashlist",
      USectionTask::SET_TASK_PRIORITY => "Set the priority of a task",
      USectionTask::SET_TASK_TOP_PRIORITY => "Set task priority to the previous highest plus one hundred",
      USectionTask::SET_SUPERTASK_PRIORITY => "Set the priority of a supertask",
      USectionTask::SET_SUPERTASK_TOP_PRIORITY => "Set supertask priority to the previous highest plus one hundred",
      USectionTask::SET_TASK_NAME => "Rename a task",
      USectionTask::SET_TASK_COLOR => "Set the color of a task",
      USectionTask::SET_TASK_CPU_ONLY => "Set if a task is CPU only or not",
      USectionTask::SET_TASK_SMALL => "Set if a task is small or not",
      USectionTask::TASK_UNASSIGN_AGENT => "Unassign an agent from a task",
      USectionTask::DELETE_TASK => "Delete a task",
      USectionTask::PURGE_TASK => "Purge a task",
      USectionTask::SET_SUPERTASK_NAME => "Set the name of a supertask",
      USectionTask::DELETE_SUPERTASK => "Delete a supertask",
      USectionTask::ARCHIVE_TASK => "Archive tasks",
      USectionTask::ARCHIVE_SUPERTASK => "Archive supertasks",
      USectionTask::GET_CRACKED => "Retrieve all cracked hashes by a task",
      USectionTask::SET_TASK_MAX_AGENTS => "Set max agents for tasks",
      USectionTask::TASK_ASSIGN_AGENT => "Assign agents to a task",
      default => "__" . $constant . "__",
    };
  }
}
