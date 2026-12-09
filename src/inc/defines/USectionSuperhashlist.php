<?php

namespace Hashtopolis\inc\defines;

class USectionSuperhashlist extends UApi {
  public const LIST_SUPERHASHLISTS  = "listSuperhashlists";
  public const GET_SUPERHASHLIST    = "getSuperhashlist";
  public const CREATE_SUPERHASHLIST = "createSuperhashlist";
  public const DELETE_SUPERHASHLIST = "deleteSuperhashlist";

  public function describe($constant): string {
    return match ($constant) {
      USectionSuperhashlist::LIST_SUPERHASHLISTS => "List all superhashlists",
      USectionSuperhashlist::GET_SUPERHASHLIST => "Get details about a superhashlist",
      USectionSuperhashlist::CREATE_SUPERHASHLIST => "Create superhashlists",
      USectionSuperhashlist::DELETE_SUPERHASHLIST => "Delete superhashlists",
      default => "__" . $constant . "__",
    };
  }
}
