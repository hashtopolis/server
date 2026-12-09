<?php

namespace Hashtopolis\inc\defines;

class USectionCracker extends UApi {
  public const LIST_CRACKERS  = "listCrackers";
  public const GET_CRACKER    = "getCracker";
  public const DELETE_VERSION = "deleteVersion";
  public const DELETE_CRACKER = "deleteCracker";

  public const CREATE_CRACKER = "createCracker";
  public const ADD_VERSION    = "addVersion";
  public const UPDATE_VERSION = "updateVersion";

  public function describe($constant): string {
    return match ($constant) {
      USectionCracker::LIST_CRACKERS => "List all crackers",
      USectionCracker::GET_CRACKER => "Get details of a cracker",
      USectionCracker::DELETE_VERSION => "Delete a specific version of a cracker",
      USectionCracker::DELETE_CRACKER => "Deleting crackers",
      USectionCracker::CREATE_CRACKER => "Create new crackers",
      USectionCracker::ADD_VERSION => "Add new cracker versions",
      USectionCracker::UPDATE_VERSION => "Update cracker versions",
      default => "__" . $constant . "__",
    };
  }
}
