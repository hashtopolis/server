<?php

namespace Hashtopolis\inc\defines;

class USectionGroup extends UApi {
  public const LIST_GROUPS        = "listGroups";
  public const GET_GROUP          = "getGroup";
  public const CREATE_GROUP       = "createGroup";
  public const ABORT_CHUNKS_GROUP = "abortChunksGroup";
  public const DELETE_GROUP       = "deleteGroup";

  public const ADD_AGENT    = "addAgent";
  public const ADD_USER     = "addUser";
  public const REMOVE_AGENT = "removeAgent";
  public const REMOVE_USER  = "removeUser";

  public function describe($constant): string {
    return match ($constant) {
      USectionGroup::LIST_GROUPS => "List all groups",
      USectionGroup::GET_GROUP => "Get details of a group",
      USectionGroup::CREATE_GROUP => "Create new groups",
      USectionGroup::ABORT_CHUNKS_GROUP => "Abort all chunks dispatched to agents of this group",
      USectionGroup::DELETE_GROUP => "Delete groups",
      USectionGroup::ADD_AGENT => "Add agents to groups",
      USectionGroup::ADD_USER => "Add users to groups",
      USectionGroup::REMOVE_AGENT => "Remove agents from groups",
      USectionGroup::REMOVE_USER => "Remove users from groups",
      default => "__" . $constant . "__",
    };
  }
}
