<?php

namespace Hashtopolis\inc\utils;


use Hashtopolis\TestBase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once(dirname(__FILE__) . '/../../TestBase.php');

final class MagicBytesTest extends TestBase
{
  /**
   * testDetectFormat checks if fct. detectformat() works properly
   * @param string $header header
   * @param MagicBytes $expected expected MagicByte Case
   * @return void
   */
  #[DataProvider('fileHeaderProvider')]
  public function testDetectFormat(string $header, MagicBytes $expected): void {
    $this->assertSame($expected, MagicBytes::detectFormat($header), 'Data set \''. $this->dataName(). '\' for unit test testDetectFormat() failed!');
  }
 
  /**
   * Tests that getRequiredMagicBytesLength returns the expected byte length for each format
   *
   * @param MagicBytes $format enum case to test
   * @param int $expectedLength expected magic bytes length
   * @return void
   */
  #[DataProvider('magicBytesLengthProvider')]
  public function testGetRequiredMagicBytesLength(MagicBytes $format, int $expectedLength): void
  {
    var_dump($expectedLength ."-".$format->getRequiredMagicBytesLength());
    $this->assertSame($expectedLength, $format->getRequiredMagicBytesLength(), 'Data set \''. $this->dataName(). '\' for unit test testGetRequiredMagicBytesLength() failed!');
  }
  
  /**
   * Provides MagicBytes enum cases and their expected required magic bytes length
   *
   * @return array<string, array{MagicBytes, int}> test cases
   */
  public static function magicBytesLengthProvider(): array
  {
    return [
      'Gzip' => [MagicBytes::Gzip, MagicBytes::MAGIC_BYTES_LENGTH_GZIP],
      'Xz' => [MagicBytes::Xz, MagicBytes::MAGIC_BYTES_LENGTH_XZ],
      'Zstd' => [MagicBytes::Zstd, MagicBytes::MAGIC_BYTES_LENGTH_ZSTD],
      'Unknown' => [MagicBytes::Unknown, -1],
    ];
  }
  
  /**
   * test data for unit test testDetectFormat()
   * @return iterable<string, array{string, MagicBytes}>
   */
  public static function fileHeaderProvider(): iterable {
    // Standard valid headers (exact length)
    yield 'gzip exact' => ["\x1F\x8B\x08", MagicBytes::Gzip];
    yield 'xz exact' => ["\xFD\x37\x7A\x58\x5A\x00", MagicBytes::Xz];
    yield 'zstd standard exact' => ["\x28\xB5\x2F\xFD", MagicBytes::Zstd];
    
    // Valid headers with trailing file data
    yield 'gzip with payload' => ["\x1F\x8B\x08\x00\x00\x00\x00\x00\x02\x03", MagicBytes::Gzip];
    yield 'xz with payload' => ["\xFD\x37\x7A\x58\x5A\x00\x00\x01\x69\x22", MagicBytes::Xz];
    yield 'zstd standard with payload' => ["\x28\xB5\x2F\xFD\x20\x00\x01\x00", MagicBytes::Zstd];
    
    // Zstd skippable frames (0x50..0x5F followed by 0x2A 0x4D 0x18)
    yield 'zstd skippable min (0x50)' => ["\x50\x2A\x4D\x18", MagicBytes::Zstd];
    yield 'zstd skippable mid (0x57)' => ["\x57\x2A\x4D\x18\x04\x00\x00\x00", MagicBytes::Zstd];
    yield 'zstd skippable max (0x5F)' => ["\x5F\x2A\x4D\x18", MagicBytes::Zstd];
    
    // Boundary / invalid Zstd skippable first-byte masks
    yield 'zstd skippable below range (0x4F)' => ["\x4F\x2A\x4D\x18", MagicBytes::Unknown];
    yield 'zstd skippable above range (0x60)' => ["\x60\x2A\x4D\x18", MagicBytes::Unknown];
    
    // Truncated / too short headers
    yield 'empty string' => ['', MagicBytes::Unknown];
    yield 'gzip truncated (2 bytes)' => ["\x1F\x8B", MagicBytes::Unknown];
    yield 'zstd standard truncated (3 bytes)' => ["\x28\xB5\x2F", MagicBytes::Unknown];
    yield 'zstd skippable truncated (3 bytes)' => ["\x50\x2A\x4D", MagicBytes::Unknown];
    yield 'xz truncated (5 bytes)' => ["\xFD\x37\x7A\x58\x5A", MagicBytes::Unknown];
    
    // Unknown / corrupted formats
    yield 'plain text' => ['Hello World', MagicBytes::Unknown];
    yield 'zip header' => ["\x50\x4B\x03\x04", MagicBytes::Unknown];
    yield 'gzip wrong compression method' => ["\x1F\x8B\x09", MagicBytes::Unknown];
    yield 'xz last byte mismatch' => ["\xFD\x37\x7A\x58\x5A\x01", MagicBytes::Unknown];
  }
}