<?php

namespace Hashtopolis\inc\defines;

class USectionSupertask extends UApi {
  public const LIST_SUPERTASKS    = "listSupertasks";
  public const GET_SUPERTASK      = "getSupertask";
  public const CREATE_SUPERTASK   = "createSupertask";
  public const IMPORT_SUPERTASK   = "importSupertask";
  public const SET_SUPERTASK_NAME = "setSupertaskName";
  public const DELETE_SUPERTASK   = "deleteSupertask";
  public const BULK_SUPERTASK     = "bulkSupertask";

  public function describe($constant): string {
    return match ($constant) {
      USectionSupertask::LIST_SUPERTASKS => "List all supertasks",
      USectionSupertask::GET_SUPERTASK => "Get details of a supertask",
      USectionSupertask::CREATE_SUPERTASK => "Create a supertask",
      USectionSupertask::IMPORT_SUPERTASK => "Import a supertask from masks",
      USectionSupertask::SET_SUPERTASK_NAME => "Rename a configured supertask",
      USectionSupertask::DELETE_SUPERTASK => "Delete a supertask",
      USectionSupertask::BULK_SUPERTASK => "Create supertask out base command with files",
      default => "__" . $constant . "__",
    };
  }
}
