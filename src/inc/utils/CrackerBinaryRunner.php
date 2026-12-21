<?php

namespace Hashtopolis\inc\utils;

use Exception;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\HTException;

/**
 * Runs cracker binaries on the server itself.
 *
 * Shared by the background jobs which have to execute a cracker binary, the
 * scan of the supported hash-modes (ScanCrackerJob) and the keyspace
 * calculation of tasks (CalculateKeyspaceJob). The binaries are
 * user-supplied, so they are never run through a shell, they only get PATH as
 * environment and every invocation is limited by a timeout.
 */
class CrackerBinaryRunner {
  /** Timeout of the 7z archive extraction in seconds. */
  private const UNPACK_TIMEOUT = 120;

  /** Name of the directory below the system temp directory the unpacked cracker binaries are kept in. */
  private const UNPACK_BASE_DIRECTORY = 'hashtopolis-crackers';


  /**
   * Unpacks the given archive into the target directory with 7z. The
   * extraction is limited by UNPACK_TIMEOUT, so a hanging or endlessly
   * busy 7z process is terminated instead of blocking the background job
   * runner.
   *
   * @param string $archive path of the archive to unpack
   * @param string $targetDir existing directory to unpack into
   * @throws HTException when the archive is missing, 7z fails or the extraction times out
   */
  public static function unpackArchive(string $archive, string $targetDir): void {
    if (!file_exists($archive)) {
      throw new HTException("The archive of the cracker binary is not stored on the server: '$archive'");
    }
    $cmd = ['7z', 'x', '-y', '-o' . $targetDir, $archive];
    // the listing 7z writes to stdout is not used, it is redirected to
    // /dev/null: an unread stdout pipe would fill up and block 7z forever
    $proc = proc_open(
      $cmd,
      [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['pipe', 'w']],
      $pipes,
      null,
      self::childEnvironment()
    );
    if (!is_resource($proc)) {
      throw new HTException("Could not start 7z to unpack the cracker binary archive!");
    }
    fclose($pipes[0]);
    stream_set_blocking($pipes[2], false);
    $stderr = '';
    // enforce the timeout by polling the still running process, draining
    // its error output while waiting
    $deadline = time() + self::UNPACK_TIMEOUT;
    $status = proc_get_status($proc);
    while ($status['running']) {
      if (time() > $deadline) {
        proc_terminate($proc);
        proc_close($proc);
        throw new HTException("Timeout while unpacking the cracker binary archive (exceeded " . self::UNPACK_TIMEOUT . " seconds)!");
      }
      $stderr .= stream_get_contents($pipes[2]) ?: '';
      usleep(100000);
      $status = proc_get_status($proc);
    }
    $stderr .= stream_get_contents($pipes[2]) ?: '';
    fclose($pipes[2]);
    $exitCode = proc_close($proc);
    if ($exitCode !== 0) {
      throw new HTException("7z failed to unpack the cracker binary archive (exit code $exitCode): " . trim($stderr));
    }
  }

  /**
   * Directory the unpacked cracker binaries are kept in, one subdirectory
   * per binary (see getUnpackedDirectory()). Every binary is unpacked once
   * and then reused by everything which runs it on the server.
   *
   * @throws HTException when the directory cannot be created
   */
  public static function getUnpackBaseDirectory(): string {
    $dir = rtrim(sys_get_temp_dir(), '/') . '/' . self::UNPACK_BASE_DIRECTORY;
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
      throw new HTException("Could not create the directory for the unpacked cracker binaries '$dir'!");
    }
    return $dir;
  }

  /**
   * Returns a directory holding the unpacked archive of the given cracker
   * binary below getUnpackBaseDirectory(), unpacking it only when needed.
   * Each binary is unpacked once, later calls reuse the directory: a binary
   * is not changed after it was uploaded. A url-referenced binary whose
   * local copy is missing is downloaded first.
   *
   * @param CrackerBinary $binary binary to unpack
   * @return string directory the archive was unpacked into
   * @throws HTException when the archive cannot be downloaded or unpacked
   * @throws Exception
   */
  public static function getUnpackedDirectory(CrackerBinary $binary): string {
    $targetDir = self::getUnpackBaseDirectory() . '/' . $binary->getId();
    if (is_dir($targetDir)) {
      return $targetDir;
    }

    $archive = CrackerScanUtils::getLocalArchivePath($binary);
    if ($binary->getFilename() === null && !file_exists($archive)) {
      try {
        CrackerUtils::storeLocalCopy($binary);
      }
      catch (HttpError $e) {
        throw new HTException($e->getMessage());
      }
    }

    // unpacked next to the target and only moved into place when complete, so
    // an interrupted unpack is never taken for an unpacked binary
    $partialDir = $targetDir . '.partial';
    if (file_exists($partialDir) || is_link($partialDir)) {
      self::removeDirectory($partialDir);
    }
    if (!mkdir($partialDir, 0700, true) && !is_dir($partialDir)) {
      throw new HTException("Could not create the directory to unpack the cracker binary into: '$partialDir'");
    }
    try {
      self::unpackArchive($archive, $partialDir);
    }
    catch (HTException $e) {
      self::removeDirectory($partialDir);
      throw $e;
    }
    if (!rename($partialDir, $targetDir)) {
      self::removeDirectory($partialDir);
      throw new HTException("Could not move the unpacked cracker binary to '$targetDir'");
    }
    return $targetDir;
  }

  /**
   * Finds the executable of the cracker in the unpack directory and makes it
   * executable, see findBinary().
   *
   * @param string $unpackDir directory the archive was unpacked into
   * @param string $binaryName binary name of the cracker, e.g. 'hashcat'
   * @return string path of the executable
   * @throws HTException when the binary is not found or cannot be made executable
   */
  public static function requireExecutable(string $unpackDir, string $binaryName): string {
    $binaryPath = self::findBinary($unpackDir, $binaryName);
    if ($binaryPath === null) {
      $candidates = self::binaryCandidates($binaryName);
      if (sizeof($candidates) == 0) {
        throw new HTException("The binary name '$binaryName' of the cracker is not a plain filename!");
      }
      throw new HTException(
        "Could not find any of '" . implode("', '", $candidates) .
          "' in the archive of the cracker binary!"
      );
    }
    if (!chmod($binaryPath, 0755) && !is_executable($binaryPath)) {
      throw new HTException("Could not make '" . basename($binaryPath) . "' executable!");
    }
    return $binaryPath;
  }

  /**
   * Runs the given binary with the given arguments and returns its stdout.
   * The executed binary is user-supplied, so only PATH is passed to it, the
   * server environment — including the database credentials — must not leak
   * to it. The arguments are passed as an array, no shell is involved.
   * stdout is drained while the binary runs: a full unread pipe would block
   * it, and reading one pipe to its end before the other would deadlock.
   * stderr is redirected to a file and only feeds the error message.
   *
   * @param string $binaryPath path of the binary to run
   * @param array<string> $args arguments passed to the binary
   * @param int $timeout timeout of the invocation in seconds
   * @param string|null $cwd working directory of the binary, null for the one of the current process
   * @return string stdout of the invocation
   * @throws HTException when the binary fails to run, exits with an error or times out
   */
  public static function runBinary(string $binaryPath, array $args, int $timeout, ?string $cwd = null): string {
    $label = basename($binaryPath) . ' ' . implode(' ', $args);
    $errorFile = tempnam(sys_get_temp_dir(), 'HTP_RUN_ERR_');
    if ($errorFile === false) {
      throw new HTException("Could not create a temporary file for the error output of '$label'!");
    }
    $proc = proc_open(
      array_merge([$binaryPath], $args),
      [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['file', $errorFile, 'w']],
      $pipes,
      $cwd,
      self::childEnvironment()
    );
    if (!is_resource($proc)) {
      unlink($errorFile);
      throw new HTException("Could not start '$label'!");
    }
    fclose($pipes[0]);
    stream_set_blocking($pipes[1], false);
    // enforce the timeout by polling the still running process, draining
    // its output while waiting
    $stdout = '';
    $deadline = time() + $timeout;
    $status = proc_get_status($proc);
    while ($status['running']) {
      if (time() > $deadline) {
        proc_terminate($proc);
        proc_close($proc);
        unlink($errorFile);
        throw new HTException("Timeout while running '$label'!");
      }
      $stdout .= stream_get_contents($pipes[1]) ?: '';
      usleep(100000);
      $status = proc_get_status($proc);
    }
    $stdout .= stream_get_contents($pipes[1]) ?: '';
    fclose($pipes[1]);
    $exitCode = proc_close($proc);
    $stderr = file_get_contents($errorFile) ?: '';
    unlink($errorFile);
    if ($exitCode !== 0) {
      throw new HTException("'$label' failed (exit code $exitCode): " . trim($stderr));
    }
    return $stdout;
  }

  /**
   * Filenames the executable of a cracker can have inside its archive, in
   * the order they are tried.
   *
   * The name stored for a cracker binary is a base name: an agent appends
   * the extension of its operating system to it (DownloadBinaryAction) and
   * looks for that file in the unpacked archive. When the file is missing,
   * the agent falls back to the name with the bitness of its host inserted
   * before the extension — the layout hashcat used up to 5.1.0,
   * 'hashcat64.bin' and 'hashcat32.bin' — so an archive shipping only the
   * suffixed name runs on an agent just fine. The server accepts both bitness
   * variants as well, so it does not fail on an archive the agents can run.
   * Only the '.bin' extension is covered: the binary is executed on this
   * server, so a Windows- or macOS-only archive cannot be run regardless of
   * the name it is found under.
   *
   * @param string $binaryName binary name of the cracker, e.g. 'hashcat'
   * @return array<string> candidate filenames, empty when the name is not a plain basename
   */
  public static function binaryCandidates(string $binaryName): array {
    // the binary name is user input, it must be a plain basename so the
    // candidates cannot escape the unpack directory with ../
    if ($binaryName !== basename($binaryName) || str_contains($binaryName, '..')) {
      return [];
    }
    return [
      $binaryName . '.bin',
      $binaryName . '64.bin',
      $binaryName . '32.bin',
    ];
  }

  /**
   * Finds the executable of the cracker in the unpack directory, looking for
   * every name of binaryCandidates() in the directory itself and in its
   * immediate subdirectories, because hashcat archives contain a version
   * subdirectory. The candidates are tried in order, so the plain name wins
   * over a bitness-suffixed one wherever the two are placed.
   */
  public static function findBinary(string $unpackDir, string $binaryName): ?string {
    // the subdirectories are listed instead of globbing for the candidate
    // itself: the binary name is user input and glob() would treat '*', '?'
    // and '[' in it as pattern metacharacters
    $directories = [$unpackDir];
    foreach (glob($unpackDir . '/*', GLOB_ONLYDIR) ?: [] as $subDirectory) {
      $directories[] = $subDirectory;
    }
    foreach (self::binaryCandidates($binaryName) as $candidate) {
      foreach ($directories as $directory) {
        $path = $directory . '/' . $candidate;
        if (file_exists($path)) {
          return $path;
        }
      }
    }
    return null;
  }

  /**
   * Recursively removes the given directory and its contents. The contents
   * come from a user-controlled archive, so symlinks must never be followed:
   * is_dir() resolves symlinks, so a link to a directory would be recursed
   * into and delete files outside the directory. Links are removed
   * themselves instead, directories are only descended into when they are
   * real directories. Hidden entries are removed as well.
   */
  public static function removeDirectory(string $dir): void {
    if (is_link($dir)) {
      @unlink($dir);
      return;
    }
    foreach (scandir($dir) ?: [] as $entry) {
      if ($entry === '.' || $entry === '..') {
        continue;
      }
      $path = $dir . '/' . $entry;
      if (is_link($path)) {
        // remove the link itself, never recurse through it
        @unlink($path);
      }
      else if (is_dir($path)) {
        self::removeDirectory($path);
      }
      else {
        @unlink($path);
      }
    }
    @rmdir($dir);
  }

  /**
   * Minimal environment for child processes: the executed binary is
   * user-supplied, so the server environment — including the database
   * credentials — must not be leaked to it. Only PATH is passed on, so the
   * spawned binaries can be resolved at all.
   */
  private static function childEnvironment(): array {
    return ['PATH' => getenv('PATH') ?: '/usr/local/bin:/usr/bin:/bin'];
  }
}
