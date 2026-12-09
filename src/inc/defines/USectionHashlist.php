<?php

namespace Hashtopolis\inc\defines;

class USectionHashlist extends UApi {
  public const LIST_HASLISTS     = "listHashlists";
  public const GET_HASHLIST      = "getHashlist";
  public const CREATE_HASHLIST   = "createHashlist";
  public const SET_HASHLIST_NAME = "setHashlistName";
  public const SET_SECRET        = "setSecret";
  public const SET_ARCHIVED      = "setArchived";

  public const IMPORT_CRACKED    = "importCracked";
  public const EXPORT_CRACKED    = "exportCracked";
  public const GENERATE_WORDLIST = "generateWordlist";
  public const EXPORT_LEFT       = "exportLeft";

  public const DELETE_HASHLIST = "deleteHashlist";
  public const GET_HASH        = "getHash";
  public const GET_CRACKED     = "getCracked";

  public function describe($constant): string {
    return match ($constant) {
      USectionHashlist::LIST_HASLISTS => "List all hashlists",
      USectionHashlist::GET_HASHLIST => "Get details of a hashlist",
      USectionHashlist::CREATE_HASHLIST => "Create a new hashlist",
      USectionHashlist::SET_HASHLIST_NAME => "Rename hashlists",
      USectionHashlist::SET_SECRET => "Set if a hashlist is secret or not",
      USectionHashlist::IMPORT_CRACKED => "Import cracked hashes",
      USectionHashlist::EXPORT_CRACKED => "Export cracked hashes",
      USectionHashlist::GENERATE_WORDLIST => "Generate wordlist from founds",
      USectionHashlist::EXPORT_LEFT => "Export a left list of uncracked hashes",
      USectionHashlist::DELETE_HASHLIST => "Delete hashlists",
      USectionHashlist::GET_HASH => "Query for specific hashes",
      USectionHashlist::GET_CRACKED => "Query cracked hashes of a hashlist",
      USectionHashlist::SET_ARCHIVED => "Query to archive/un-archie hashlist",
      default => "__" . $constant . "__",
    };
  }
}
