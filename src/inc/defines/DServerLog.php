<?php

namespace Hashtopolis\inc\defines;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\inc\utils\Lock;
use Hashtopolis\inc\utils\LockUtils;
use Hashtopolis\inc\SConfig;

class DServerLog {
  public const TRACE   = 0;
  public const DEBUG   = 10;
  public const INFO    = 20;
  public const WARNING = 30;
  public const ERROR   = 40;
  public const FATAL   = 50;

  /**
   * @throws Exception
   */
  public static function log($level, $message, $data = []): void {
    if ($level >= SConfig::getInstance()->getVal(DConfig::SERVER_LOG_LEVEL)) {
      // log it
      LockUtils::get(Lock::LOG);
      $filename = Factory::getStoredValueFactory()->get(DDirectories::LOG)->getVal() . "/" . date("Y-m-d") . ".log";
      if (sizeof($data) > 0) {
        $message .= " ###";
        foreach ($data as $d) {
          if (is_object($d) && method_exists($d, "expose")) {
            $d = $d->expose();
          }
          else if (is_object($d)) {
            $d = (array)$d;
          }
          $message .= " " . json_encode($d) . "EOD";
        }
      }
      if (SConfig::getInstance()->getVal(DConfig::SERVER_LOG_LEVEL) <= DServerLog::DEBUG) {
        $key = array_search(__FUNCTION__, array_column(debug_backtrace(), 'function'));
        $file = str_replace('\\', '/', debug_backtrace()[$key]['file']);
        $basePath = str_replace("inc/defines", "", str_replace('\\', '/', dirname(__FILE__)));
        $file = str_replace($basePath, "", $file);
        $lineNum = debug_backtrace()[$key]['line'];
        $line = sprintf("[%s][%-5s][%s:%s]: %s\n", date("Y-m-d H:i:s T O"), DServerLog::getLevelName($level), $file, $lineNum, $message);
      }
      else {
        $line = sprintf("[%s][%-5s]: %s\n", date("Y-m-d H:i:s T O"), DServerLog::getLevelName($level), $message);
      }
      file_put_contents($filename, $line, FILE_APPEND);
      LockUtils::release(Lock::LOG);
    }
  }

  public static function getLevelName(int $level): string {
    return match ($level) {
      DServerLog::TRACE => "TRACE",
      DServerLog::DEBUG => "DEBUG",
      DServerLog::INFO => "INFO",
      DServerLog::WARNING => "WARN",
      DServerLog::ERROR => "ERROR",
      DServerLog::FATAL => "FATAL",
      default => "EMPTY",
    };
  }
}
