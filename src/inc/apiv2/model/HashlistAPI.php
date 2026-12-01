<?php

namespace Hashtopolis\inc\apiv2\model;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Aggregation;
use Hashtopolis\dba\ComparisonFilter;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\defines\UQueryHashlist;
use Hashtopolis\inc\utils\AccessUtils;
use Hashtopolis\inc\utils\HashlistUtils;
use Hashtopolis\dba\models\AccessGroup;
use Hashtopolis\dba\ContainFilter;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\JoinFilter;

use Hashtopolis\dba\models\Hash;
use Hashtopolis\dba\models\HashType;
use Hashtopolis\dba\models\Hashlist;
use Hashtopolis\dba\models\HashlistHashlist;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\models\TaskWrapper;

use Hashtopolis\dba\models\User;
use Hashtopolis\inc\apiv2\common\AbstractModelAPI;
use Hashtopolis\inc\HTException;
use Middlewares\Utils\HttpErrorException;
use Psr\Http\Message\ServerRequestInterface as Request;
use Hashtopolis\inc\Util;


/**
 * @extends AbstractModelAPI<Hashlist>
 */
class HashlistAPI extends AbstractModelAPI {
  private array $taskCounts = [];

  public static function getBaseUri(): string {
    return "/api/v2/ui/hashlists";
  }
  
  public static function getDBAclass(): string {
    return Hashlist::class;
  }
  
  
  public static function getToOneRelationships(): array {
    return [
      'accessGroup' => [
        'key' => Hashlist::ACCESS_GROUP_ID,
        
        'relationType' => AccessGroup::class,
        'relationKey' => AccessGroup::ACCESS_GROUP_ID,
      ],
      'hashType' => [
        'key' => Hashlist::HASH_TYPE_ID,
        
        'relationType' => HashType::class,
        'relationKey' => HashType::HASH_TYPE_ID,
      ],
    ];
  }
  
  
  public static function getToManyRelationships(): array {
    return [
      'hashes' => [
        'key' => Hashlist::HASHLIST_ID,
        
        'relationType' => Hash::class,
        'relationKey' => Hash::HASHLIST_ID,
      ],
      /* Special case due to superhashlist setup. PARENT_HASHLIST_ID in use in intermediate table */
      'hashlists' => [
        'key' => Hashlist::HASHLIST_ID,
        
        'junctionTableType' => HashlistHashlist::class,
        'junctionTableFilterField' => HashlistHashlist::PARENT_HASHLIST_ID,
        'junctionTableJoinField' => HashlistHashlist::HASHLIST_ID,
        
        'relationType' => Hashlist::class,
        'relationKey' => Hashlist::HASHLIST_ID,
      ],
      'tasks' => [
        'key' => Hashlist::HASHLIST_ID,
        
        'junctionTableType' => TaskWrapper::class,
        'junctionTableFilterField' => TaskWrapper::HASHLIST_ID,
        'junctionTableJoinField' => TaskWrapper::TASK_WRAPPER_ID,
        
        'relationType' => Task::class,
        'relationKey' => Task::TASK_WRAPPER_ID,
      ],
    ];
  }
  
  /**
   * @param Hashlist $object
   * @throws Exception
   */
  protected function getSingleACL(User $user, AbstractModel $object): bool {
    $accessGroupsUser = Util::arrayOfIds(AccessUtils::getAccessGroupsOfUser($user));
    
    return in_array($object->getAccessGroupId(), $accessGroupsUser);
  }
  
  /**
   * @throws Exception
   */
  protected function getFilterACL(): array {
    return [
      Factory::FILTER => [
        new ContainFilter(Hashlist::ACCESS_GROUP_ID, Util::arrayOfIds(AccessUtils::getAccessGroupsOfUser($this->getCurrentUser())))
      ]
    ];
  }
  
  public function getAggregateFieldsets(): array {
    return ['hashlist' => ['taskCount' => fn(AbstractModel $object) => $this->taskCounts[$object->getId()] ?? null]];
  }

  public static function getAggregateFeatures(): array {
    return ['taskCount' => self::aggregateFeature('int', 'taskCount')];
  }

  public function aggregateData(AbstractModel $object, array &$includedData = [], ?array $aggregateFieldsets = null): array {
    // Only GET responses prepare these counts. A write response can include
    // a hashlist without parsing its aggregate options after the save.
    if (!isset($this->taskCounts[$object->getId()])) {
      return [];
    }
    return parent::aggregateData($object, $includedData, $aggregateFieldsets);
  }

  /** @param Hashlist[] $objects */
  protected function prepareAggregates(array $objects, Request $request): bool {
    $this->taskCounts = [];
    if ($request->getMethod() !== 'GET') {
      return false;
    }
    $aggregate = $request->getQueryParams()['aggregate']['hashlist'] ?? null;
    if ($aggregate === null) {
      return false;
    }
    if (!is_string($aggregate) || array_diff(explode(',', $aggregate), array_keys($this->getAggregateFieldsets()['hashlist']))) {
      throw new HttpError("Invalid aggregation requested!");
    }

    $this->authorizeStrict($request, [Task::PERM_READ]);
    if ($objects === []) {
      return false;
    }

    $groups = Util::arrayOfIds(AccessUtils::getAccessGroupsOfUser($this->getCurrentUser()));
    // Some relationships do not apply the related model's access-group filter.
    $ids = [];
    foreach ($objects as $hashlist) {
      if (in_array($hashlist->getAccessGroupId(), $groups, true)) {
        $ids[$hashlist->getId()] = $hashlist->getId();
      }
    }
    if ($ids !== []) {
      $this->taskCounts = $this->countTasksForHashlists(array_values($ids), $groups);
    }
    return $this->taskCounts !== [];
  }

  /**
   * Count actual Task rows, including archived tasks and tasks deployed through a supertask.
   * A member hashlist also counts tasks attached to visible parent superhashlists.
   *
   * @param int[] $ids
   * @param int[] $groups
   * @return array<int, int>
   */
  private function countTasksForHashlists(array $ids, array $groups): array {
    $hashlists = Factory::getHashlistFactory();
    $wrappers = Factory::getTaskWrapperFactory();
    $tasks = Factory::getTaskFactory();
    $direct = $wrappers->multicolAggregationFilter([
      Factory::JOIN => new JoinFilter($tasks, TaskWrapper::TASK_WRAPPER_ID, Task::TASK_WRAPPER_ID),
      Factory::FILTER => new ContainFilter(TaskWrapper::HASHLIST_ID, $ids),
      Factory::GROUP => [TaskWrapper::HASHLIST_ID],
    ], [new Aggregation(Task::TASK_ID, Aggregation::COUNT, $tasks)]);

    // Duplicate memberships must not multiply counts. Self-links are already counted directly.
    $parents = Factory::getHashlistHashlistFactory()->multicolAggregationFilter([
      Factory::JOIN => [
        new JoinFilter($hashlists, HashlistHashlist::PARENT_HASHLIST_ID, Hashlist::HASHLIST_ID),
        new JoinFilter($wrappers, Hashlist::HASHLIST_ID, TaskWrapper::HASHLIST_ID, $hashlists),
        new JoinFilter($tasks, TaskWrapper::TASK_WRAPPER_ID, Task::TASK_WRAPPER_ID, $wrappers),
      ],
      Factory::FILTER => [
        new ContainFilter(HashlistHashlist::HASHLIST_ID, $ids),
        new ContainFilter(Hashlist::ACCESS_GROUP_ID, $groups, $hashlists),
        new ComparisonFilter(HashlistHashlist::HASHLIST_ID, HashlistHashlist::PARENT_HASHLIST_ID, '<>'),
      ],
      Factory::GROUP => [HashlistHashlist::HASHLIST_ID],
    ], [new Aggregation(Task::TASK_ID, Aggregation::COUNT_DISTINCT, $tasks)]);

    $counts = [];
    foreach ($ids as $id) {
      $counts[$id] = (int)($direct[$id] ?? 0) + (int)($parents[$id] ?? 0);
    }
    return $counts;
  }

  public function getFormFields(): array {
    // TODO Form declarations in more generic class to allow auto-generated OpenAPI specifications
    return [
      "hashlistSeperator" => ['type' => 'str', "null" => True],
      "sourceType" => ['type' => 'str'],
      "sourceData" => ['type' => 'str'],
    ];
  }
  
  /**
   * @throws HttpErrorException
   * @throws HttpError
   * @throws HTException
   */
  protected function createObject(array $data): int {
    // Cast to createHashlist compatible upload format
    $dummyPost = [];
    switch ($data["sourceType"]) {
      case "paste":
        $dummyPost["hashfield"] = base64_decode($data["sourceData"]);
        break;
      case "import":
        $dummyPost["importfile"] = $data["sourceData"];
        break;
      case "url":
        $dummyPost["url"] = $data["sourceData"];
        break;
      default:
        // TODO: Choice validation are model based checks
        throw new HttpErrorException("sourceType value '" . $data["sourceType"] . "' is not supported (choices paste, import, url");
    }
    
    if ($data["sourceType"] == "paste") {
      if (strlen($data["sourceData"]) == 0) {
        throw new HttpError("sourceType=paste, requires sourceData to be non-empty");
      }
      else if (!$dummyPost["hashfield"]) {
        throw new HttpError("sourceData not valid base64 encoding");
      }
    }
    
    $hashlist = HashlistUtils::createHashlist(
      $data[Hashlist::HASHLIST_NAME],
      $data[Hashlist::IS_SALTED],
      $data[Hashlist::IS_SECRET],
      $data[Hashlist::HEX_SALT],
      $data["saltSeparator"] ?? "",
      $data[Hashlist::FORMAT],
      $data[Hashlist::HASH_TYPE_ID],
      $data[Hashlist::SALT_SEPARATOR] ?? $data["saltSeparator"] ?? "",
      $data[UQueryHashlist::HASHLIST_ACCESS_GROUP_ID],
      $data["sourceType"],
      $dummyPost,
      [],
      $this->getCurrentUser(),
      $data[Hashlist::BRAIN_ID],
      $data[Hashlist::BRAIN_FEATURES]
    );
    
    // Modify fields not set on hashlist creation
    if (array_key_exists("notes", $data)) {
      HashlistUtils::editNotes($hashlist->getId(), $data["notes"], $this->getCurrentUser());
    }
    HashlistUtils::setArchived($hashlist->getId(), $data[UQueryHashlist::HASHLIST_IS_ARCHIVED], $this->getCurrentUser());
    
    return $hashlist->getId();
  }
  
  /**
   * @param Hashlist $object
   * @throws HTException
   */
  protected function deleteObject(AbstractModel $object): void {
    HashlistUtils::delete($object->getId(), $this->getCurrentUser());
  }
  
  protected function getUpdateHandlers($id, $current_user): array {
    return [
      Hashlist::IS_ARCHIVED => fn($value) => HashlistUtils::setArchived($id, $value, $current_user),
      Hashlist::NOTES => fn($value) => HashlistUtils::editNotes($id, $value, $current_user),
      Hashlist::IS_SECRET => fn($value) => HashlistUtils::setSecret($id, $value, $current_user),
      Hashlist::HASHLIST_NAME => fn($value) => HashlistUtils::rename($id, $value, $current_user),
      Hashlist::ACCESS_GROUP_ID => fn($value) => HashlistUtils::changeAccessGroup($id, $value, $current_user)
    ];
  }
}
