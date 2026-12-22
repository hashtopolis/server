<?php

namespace Hashtopolis\inc\apiv2\helper;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\models\Task;
use Hashtopolis\inc\apiv2\common\AbstractHelperAPI;
use Hashtopolis\inc\apiv2\error\HttpConflict;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\ResourceNotFoundError;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\utils\KeyspaceUtils;
use Hashtopolis\inc\utils\TaskUtils;

class RecalculateKeyspaceHelperAPI extends AbstractHelperAPI {
  public static function getBaseUri(): string {
    return "/api/v2/helper/recalculateKeyspace";
  }

  public static function getAvailableMethods(): array {
    return ['POST'];
  }

  public function getRequiredPermissions(string $method): array {
    return [Task::PERM_UPDATE];
  }

  /**
   * taskId is the id of the task whose keyspace should be calculated again.
   */
  public function getFormFields(): array {
    return [
      Task::TASK_ID => ["type" => "int"],
    ];
  }

  public static function getResponse(): string {
    return "Task";
  }

  /**
   * Endpoint to enqueue the keyspace calculation of a task again, e.g. after a
   * failed calculation. Only tasks whose keyspace is not known yet can be
   * recalculated, a task with a keyspace has to be purged first, which
   * enqueues the calculation by itself. A task whose calculation is already
   * pending or running gets no second one. The keyspace is calculated
   * asynchronously by the background job runner.
   *
   * @param $data
   * @return AbstractModel|array|null
   * @throws Exception
   * @throws HTException
   * @throws HttpConflict
   * @throws HttpError
   * @throws ResourceNotFoundError
   */
  public function actionPost($data): AbstractModel|array|null {
    $task = self::getTask($data[Task::TASK_ID]);
    // checks the access permissions of the user to the task
    $task = TaskUtils::getTask($task->getId(), $this->getCurrentUser());
    if (TaskUtils::isKeyspaceKnown($task)) {
      throw new HttpConflict("The task already has a keyspace, purge the task to calculate it again!");
    }
    if (KeyspaceUtils::isCalculationScheduled($task)) {
      throw new HttpConflict("The keyspace calculation of the task is already scheduled!");
    }

    TaskUtils::scheduleKeyspaceCalculation($task, $this->getCurrentUser());
    return $task;
  }
}
