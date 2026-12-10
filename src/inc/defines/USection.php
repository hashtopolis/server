<?php

namespace Hashtopolis\inc\defines;

class USection extends UApi {
  public const TEST          = "test";
  public const AGENT         = "agent";
  public const TASK          = "task";
  public const PRETASK       = "pretask";
  public const SUPERTASK     = "supertask";
  public const HASHLIST      = "hashlist";
  public const SUPERHASHLIST = "superhashlist";
  public const FILE          = "file";
  public const CRACKER       = "cracker";
  public const CONFIG        = "config";
  public const USER          = "user";
  public const GROUP         = "group";
  public const ACCESS        = "access";
  public const ACCOUNT       = "account";

  public function describe($section) {
    // placeholder
    return $section;
  }
}
