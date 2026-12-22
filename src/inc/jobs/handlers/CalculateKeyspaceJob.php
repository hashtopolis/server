<?php

namespace Hashtopolis\inc\jobs\handlers;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\BackgroundJob;
use Hashtopolis\dba\models\Task;
use Hashtopolis\inc\defines\DBackgroundJobType;
use Hashtopolis\inc\defines\DLogEntry;
use Hashtopolis\inc\defines\DLogEntryIssuer;
use Hashtopolis\inc\defines\DServerLog;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\jobs\BackgroundJobHandler;
use Hashtopolis\inc\jobs\BackgroundJobResult;
use Hashtopolis\inc\jobs\payload\JobPayloadField;
use Hashtopolis\inc\Util;
use Hashtopolis\inc\utils\KeyspaceUtils;

/**
 * Calculates the keyspace of a task on the server, see KeyspaceUtils. Agents
 * only pick up tasks whose keyspace is known, so a task becomes available to
 * them once this job succeeded. A failed calculation leaves the keyspace at 0
 * and the task is never handed out; the reason is recorded in the result of
 * the job and in the log.
 */
class CalculateKeyspaceJob implements BackgroundJobHandler {
  /** Maximum length of the result message of a background job. */
  private const MAX_MESSAGE_LENGTH = 1024;

  public static function getJobType(): string {
    return DBackgroundJobType::CALCULATE_KEYSPACE;
  }

  public static function getPayloadDefinition(): array {
    return [
      Task::TASK_ID => new JobPayloadField(JobPayloadField::TYPE_INT),
    ];
  }

  public function getMaxRuntime(): int {
    // the unpacking of the cracker binary plus the keyspace calculation itself
    return KeyspaceUtils::KEYSPACE_TIMEOUT + 300;
  }

  /**
   * @throws Exception
   */
  public function execute(BackgroundJob $job, array $payload): BackgroundJobResult {
    $taskId = $payload[Task::TASK_ID];
    $task = Factory::getTaskFactory()->get($taskId);
    // the task might have been deleted, or the keyspace calculated by an
    // earlier job, since the job was enqueued
    if ($task === null) {
      return new BackgroundJobResult(0, "Task $taskId does not exist anymore, keyspace calculation skipped.");
    }
    if ($task->getKeyspace() != 0) {
      return new BackgroundJobResult(0, "Task $taskId already has a keyspace of " . $task->getKeyspace() . ", calculation skipped.");
    }

    try {
      $keyspace = KeyspaceUtils::calculateKeyspace($task);
    }
    catch (HTException $e) {
      $message = "Keyspace calculation of task $taskId failed: " . $e->getMessage();
      DServerLog::log(DServerLog::WARNING, $message, [$task]);
      Util::createLogEntry(DLogEntryIssuer::API, 'server', DLogEntry::ERROR, substr($message, 0, self::MAX_MESSAGE_LENGTH));
      return new BackgroundJobResult(-1, substr($message, 0, self::MAX_MESSAGE_LENGTH));
    }

    if (!KeyspaceUtils::storeKeyspace($task, $keyspace)) {
      return new BackgroundJobResult(0, "Task $taskId changed during the keyspace calculation, the calculated keyspace $keyspace was discarded.");
    }
    return new BackgroundJobResult(0, "Calculated keyspace $keyspace for task $taskId.");
  }
}
