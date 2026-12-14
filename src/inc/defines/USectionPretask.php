<?php

namespace Hashtopolis\inc\defines;

class USectionPretask extends UApi {
  public const LIST_PRETASKS  = "listPretasks";
  public const GET_PRETASK    = "getPretask";
  public const CREATE_PRETASK = "createPretask";

  public const SET_PRETASK_PRIORITY   = "setPretaskPriority";
  public const SET_PRETASK_MAX_AGENTS = "setPretaskMaxAgents";
  public const SET_PRETASK_NAME       = "setPretaskName";
  public const SET_PRETASK_COLOR      = "setPretaskColor";
  public const SET_PRETASK_CHUNKSIZE  = "setPretaskChunksize";
  public const SET_PRETASK_CPU_ONLY   = "setPretaskCpuOnly";
  public const SET_PRETASK_SMALL      = "setPretaskSmall";
  public const DELETE_PRETASK         = "deletePretask";

  public function describe($constant): string {
    return match ($constant) {
      USectionPretask::LIST_PRETASKS => "List all preconfigured tasks",
      USectionPretask::GET_PRETASK => "Get details about a preconfigured task",
      USectionPretask::CREATE_PRETASK => "Create preconfigured tasks",
      USectionPretask::SET_PRETASK_PRIORITY => "Set preconfigured tasks priorities",
      USectionPretask::SET_PRETASK_NAME => "Rename preconfigured tasks",
      USectionPretask::SET_PRETASK_COLOR => "Set the color of a preconfigured task",
      USectionPretask::SET_PRETASK_CHUNKSIZE => "Change the chunk size for a preconfigured task",
      USectionPretask::SET_PRETASK_CPU_ONLY => "Set if a preconfigured task is CPU only or not",
      USectionPretask::SET_PRETASK_SMALL => "Set if a preconfigured task is small or not",
      USectionPretask::DELETE_PRETASK => "Delete preconfigured tasks",
      USectionPretask::SET_PRETASK_MAX_AGENTS => "Set max agents for a preconfigured task",
      default => "__" . $constant . "__",
    };
  }
}
