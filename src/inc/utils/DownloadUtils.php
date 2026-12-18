<?php

namespace Hashtopolis\inc\utils;

use Hashtopolis\inc\Util;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpForbiddenException;

/**
 * Utilities to stream files as a download response, with support for ETag
 * based caching and partial content (HTTP range) requests.
 */
class DownloadUtils {
  /** Content type of a .7z download */
  public const SEVEN_ZIP_MEDIA_TYPE = "application/x-7z-compressed";

  /** Content type of every other download */
  public const DOWNLOAD_MEDIA_TYPE = "application/force-download";

  /** The content types startDownload() answers with, for the spec of the helpers that use it */
  public const MEDIA_TYPES = [self::SEVEN_ZIP_MEDIA_TYPE, self::DOWNLOAD_MEDIA_TYPE];

  /**
   * Handles a HTTP range request for a file download. Parses the range given
   * in the 'Range' header, ensures the range is valid and updates the file
   * pointer accordingly.
   *
   * @param int &$start A reference to the starting byte of the range. This value will be updated.
   * @param int &$end A reference to the ending byte of the range. This value will be updated.
   * @param int $size The total size of the content in bytes.
   * @param resource $fp A file pointer resource to seek to the correct position for the range.
   * @return bool Returns `true` if the range request is valid and successfully processed, or `false` otherwise.
   *
   * @throws InvalidArgumentException If the `Range` header is malformed.
   *
   * @note This function assumes the presence of the `HTTP_RANGE` header in the `$_SERVER` superglobal.
   */
  public static function handleRangeRequest(int &$start, int &$end, int $size, $fp): bool {
    $c_end = $end;

    list(, $range) = explode('=', $_SERVER['HTTP_RANGE'], 2);

    if (str_contains($range, ',')) {
      return false;
    }
    $range = explode('-', $range, 2);
    if ($range[0] === '') {
      if (!isset($range[1]) || !ctype_digit($range[1]) || (int)$range[1] == 0) {
        return false;
      }
      $c_start = max(0, $size - (int)$range[1]);
      $c_end = $size - 1;
    }
    else {
      if (!ctype_digit($range[0])) {
        return false;
      }
      $c_start = (int)$range[0];
      if (isset($range[1]) && $range[1] !== '' && ctype_digit($range[1])) {
        $c_end = (int)$range[1];
      }
      else if (isset($range[1]) && $range[1] === '') {
        $c_end = $size - 1;
      }
      else {
        return false;
      }
    }
    if ($c_end > $end) {
      $c_end = $end;
    }
    if ($c_start > $c_end || $c_start > $size - 1 || $c_end >= $size) {
      return false;
    }
    $start = $c_start;
    $end = $c_end;
    fseek($fp, $start);
    return true;
  }

  /**
   * Streams the given file as a download response, handling ETag based
   * caching ('If-None-Match') and partial content ('Range') requests.
   *
   * @param Request $request
   * @param Response $response
   * @param string $path Absolute path of the file to stream
   * @param string|null $displayName Filename to announce to the client, defaults to the base name of the path
   * @param string|null $checksum BLAKE3 checksum of the file, advertised as Repr-Digest when known
   * @return Response
   * @throws HttpForbiddenException
   */
  public static function startDownload(Request $request, Response $response, string $path, ?string $displayName = null, ?string $checksum = null): Response {
    if ($displayName === null) {
      $displayName = basename($path);
    }
    $size = Util::filesize($path);
    $lastModified = filemtime($path);

    $etag = md5($lastModified . $size);
    $ifNoneMatch = $request->getHeaderLine('If-None-Match');
    if ($ifNoneMatch === $etag) {
      return $response->withStatus(304);
    }

    $exp = explode(".", $path);
    if ($exp[sizeof($exp) - 1] == '7z') {
      $contentType = self::SEVEN_ZIP_MEDIA_TYPE;
    }
    else {
      $contentType = self::DOWNLOAD_MEDIA_TYPE;
    }
    $fp = @fopen($path, "rb");

    if (!$fp) {
      throw new HttpForbiddenException($request, "Can't open the file");
    }

    $start = 0;          // Start byte
    $end = $size - 1;    // End byte

    $status = 200;
    if (isset($_SERVER['HTTP_RANGE'])) {
      if (!DownloadUtils::handleRangeRequest($start, $end, $size, $fp)) {
        fclose($fp);
        return $response->withStatus(416)
          ->withHeader("Content-Range", "bytes $start-$end/$size");
      }
      else {
        $status = 206;
      }
    }

    $length = $end - $start + 1; //content-length
    $buffer = 1024 * 100;
    $stream = $response->getBody();
    while (!feof($fp) && ($p = ftell($fp)) <= $end) {
      if ($p + $buffer > $end) {
        $buffer = $end - $p + 1;
      }
      $stream->write(fread($fp, $buffer));
    }
    fclose($fp);

    $response = $response->withStatus($status)
      ->withHeader("Content-Type", $contentType)
      ->withHeader("Content-Description", $displayName)
      ->withHeader("Content-Disposition", "attachment; filename=\"" . $displayName . "\"")
      ->withHeader("Accept-Ranges", "Byte")
      ->withHeader("Content-Range", "bytes $start-$end/$size")
      ->withHeader("Content-Length", $length)
      ->withHeader("ETag", $etag);

    /* Repr-Digest (RFC 9530) describes the full representation rather than the bytes of this
       particular message, so it stays correct on a 206 partial response and lets a client verify
       the complete file once it has all of it. It must be listed in Access-Control-Expose-Headers,
       as exposed headers are configured per endpoint here and a browser cannot read it otherwise. */
    $reprDigest = FileChecksumUtils::toReprDigest($checksum);
    if ($reprDigest !== null) {
      $response = $response->withHeader("Repr-Digest", $reprDigest)
        ->withHeader("Access-Control-Expose-Headers", "Repr-Digest");
    }

    return $response;
  }
}
