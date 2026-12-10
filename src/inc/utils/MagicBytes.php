<?php

namespace Hashtopolis\inc\utils;

enum MagicBytes
{
  public const MAGIC_BYTES_LENGTH_GZIP = 3;
  public const MAGIC_BYTES_LENGTH_XZ = 6;
  public const MAGIC_BYTES_LENGTH_ZSTD = 4;

  case Gzip;
  case Xz;
  case Zstd;
  case Unknown;


  /**
   * detectFormat checks the file header and detects format
   * note: The implementation of this method is similar to hashcat code (https://gist.github.com/four-random-common-words/967f8aa399ce191de17ab556ab884df9)
   * @param string $header file header
   * @return self returns found case
   */
  public static function detectFormat(string $header): self
  {
    return match (true) {
      strlen($header) >= self::MAGIC_BYTES_LENGTH_ZSTD && self::isZstdFrameSkippable($header) => self::Zstd,
      strlen($header) >= self::MAGIC_BYTES_LENGTH_ZSTD && substr($header, 0, self::MAGIC_BYTES_LENGTH_ZSTD) === "\x28\xB5\x2F\xFD" => self::Zstd,
      strlen($header) >= self::MAGIC_BYTES_LENGTH_XZ && substr($header, 0, self::MAGIC_BYTES_LENGTH_XZ) === "\xFD\x37\x7A\x58\x5A\x00" => self::Xz,
      strlen($header) >= self::MAGIC_BYTES_LENGTH_GZIP && substr($header, 0, self::MAGIC_BYTES_LENGTH_GZIP) === "\x1F\x8B\x08" => self::Gzip,
      default => self::Unknown,
    };
  }

  /**
   * This fct. returns the required magic bytes length for the specific format case.
   *
   * @return int returns required byte length for known case. Otherwise -1 is returned
   */
  public function getRequiredMagicBytesLength(): int
  {
    return match ($this) {
      self::Gzip => self::MAGIC_BYTES_LENGTH_GZIP,
      self::Xz => self::MAGIC_BYTES_LENGTH_XZ,
      self::Zstd => self::MAGIC_BYTES_LENGTH_ZSTD,
      default => -1,
    };
  }

  /**
   * isZstdFrameSkippable checks if it is a skippable frame
   * @param string $header file header
   * @return bool true if it is skippable frame. Otherwise false
   */
  private static function isZstdFrameSkippable(string $header): bool
  {
    return (ord($header[0]) & 0xf0) === 0x50
      && substr($header, 1, 3) === "\x2a\x4d\x18";
  }
}
