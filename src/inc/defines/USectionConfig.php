<?php

namespace Hashtopolis\inc\defines;

class USectionConfig extends UApi {
  public const LIST_SECTIONS = "listSections";
  public const LIST_CONFIG   = "listConfig";
  public const GET_CONFIG    = "getConfig";
  public const SET_CONFIG    = "setConfig";

  public function describe($constant): string {
    return match ($constant) {
      USectionConfig::LIST_SECTIONS => "List available sections in config",
      USectionConfig::LIST_CONFIG => "List config options of a given section",
      USectionConfig::GET_CONFIG => "Get current value of a config",
      USectionConfig::SET_CONFIG => "Change values of configs",
      default => "__" . $constant . "__",
    };
  }
}
