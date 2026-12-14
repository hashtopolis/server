<?php

namespace Hashtopolis\inc\defines;

class DPlatforms {
  public const LINUX   = "linux";
  public const WINDOWS = "win";
  public const MAC_OSX = "osx";

  public static function getName(string $type): string {
    return match ($type) {
      DPlatforms::LINUX => "Linux",
      DPlatforms::MAC_OSX => "Max OSX",
      DPlatforms::WINDOWS => "Windows",
      default => "Unknown",
    };
  }
}
