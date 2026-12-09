<?php

namespace Hashtopolis\inc\apiv2\model;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\dba\models\File;
use Hashtopolis\dba\models\FilePretask;
use Hashtopolis\dba\JoinFilter;
use Hashtopolis\dba\models\Pretask;
use Hashtopolis\inc\apiv2\common\AbstractModelAPI;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\utils\PretaskUtils;

/**
 * @extends AbstractModelAPI<Pretask>
 */
class PreTaskAPI extends AbstractModelAPI {
  public static function getBaseUri(): string {
    return "/api/v2/ui/pretasks";
  }

  public static function getDBAclass(): string {
    return Pretask::class;
  }

  /**
   * The server sets isMaskImport (only the mask supertask builder creates mask imports), so a create no longer
   * has to send it. A value sent is still accepted and ignored, because clients send one today.
   */
  public static function getCreateDefaults(): array {
    return [Pretask::IS_MASK_IMPORT => false];
  }

  public static function getToManyRelationships(): array {
    return [
      'pretaskFiles' => [
        'key' => Pretask::PRETASK_ID,

        'junctionTableType' => FilePretask::class,
        'junctionTableFilterField' => FilePretask::PRETASK_ID,
        'junctionTableJoinField' => FilePretask::FILE_ID,

        'relationType' => File::class,
        'relationKey' => File::FILE_ID,
      ],
    ];
  }

  public function getFormFields(): array {
    // TODO Form declarations in more generic class to allow auto-generated OpenAPI specifications
    return [
      "files" => ['type' => 'array', 'subtype' => 'int']
    ];
  }

  public function getAggregateFieldsets(): array {
    return [
      'pretask' => [
        'auxiliaryKeyspace' => [$this, 'getAggregateAuxiliaryKeyspace'],
      ]
    ];
  }

  public static function getAggregateFeatures(): array {
    return [
      'auxiliaryKeyspace' => self::aggregateFeature('int', 'auxiliaryKeyspace'),
    ];
  }

  /**
   * @param Pretask $object
   * @return int
   * @throws Exception
   */
  protected function getAggregateAuxiliaryKeyspace(AbstractModel $object): int {
    $qF1 = new QueryFilter(FilePretask::PRETASK_ID, $object->getId(), "=", Factory::getFilePretaskFactory());
    $jF1 = new JoinFilter(Factory::getFilePretaskFactory(), File::FILE_ID, FilePretask::FILE_ID);
    $files = Factory::getFileFactory()->filter([Factory::FILTER => $qF1, Factory::JOIN => $jF1]);
    $files = $files[Factory::getFileFactory()->getModelName()];

    $lineCountProduct = 1;
    foreach ($files as $file) {
      $lineCount = $file->getLineCount();
      if ($lineCount !== null) {
        $lineCountProduct = $lineCountProduct * $lineCount;
      }
    }
    return $lineCountProduct;
  }

  /**
   * @throws HttpError
   */
  protected function createObject(array $data): int {
    /* Use quirk on 'files' since this is casted to DB representation  */
    $pretask = PretaskUtils::createPretask(
      $data[PreTask::TASK_NAME],
      $data[PreTask::ATTACK_CMD],
      $data[PreTask::CHUNK_TIME],
      $data[PreTask::STATUS_TIMER],
      $data[PreTask::COLOR],
      $data[PreTask::IS_CPU_TASK],
      $data[PreTask::IS_SMALL],
      $data[PreTask::USE_NEW_BENCH],
      $this->db2json($this->getFeatures()['files'], $data["files"]),
      $data[PreTask::CRACKER_BINARY_TYPE_ID],
      $data[PreTask::MAX_AGENTS],
      $data[PreTask::PRIORITY]
    );
    return $pretask->getId();
  }

  protected function getUpdateHandlers($id, $current_user): array {
    return [
      Pretask::ATTACK_CMD => fn($value) => PretaskUtils::changeAttack($id, $value),
      Pretask::COLOR => fn($value) => PretaskUtils::setColor($id, $value),
      Pretask::TASK_NAME => fn($value) => PretaskUtils::renamePretask($id, $value),
      Pretask::MAX_AGENTS => fn($value) => PretaskUtils::setMaxAgents($id, $value),
    ];
  }

  /**
   * @param Pretask $object
   * @throws HTException
   */
  protected function deleteObject(AbstractModel $object): void {
    PretaskUtils::deletePretask($object->getId());
  }
}
