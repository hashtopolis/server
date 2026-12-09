<?php

namespace Hashtopolis\inc\apiv2\helper;

use Hashtopolis\dba\AbstractModel;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\ResourceNotFoundError;
use Hashtopolis\inc\utils\HashlistUtils;
use Hashtopolis\dba\models\Hash;
use Hashtopolis\dba\models\Hashlist;
use Hashtopolis\inc\apiv2\common\AbstractHelperAPI;
use Hashtopolis\inc\HTException;
use Middlewares\Utils\HttpErrorException;

class ImportCrackedHashesHelperAPI extends AbstractHelperAPI {
  public static function getBaseUri(): string {
    return "/api/v2/helper/importCrackedHashes";
  }

  public static function getAvailableMethods(): array {
    return ['POST'];
  }

  public function getRequiredPermissions(string $method): array {
    return [Hashlist::PERM_UPDATE, Hash::PERM_UPDATE];
  }

  /**
   * HashlistId is the Id of the hashlist where you want to import the cracked hashes into.
   * SourceData is the cracked hashes you want to import.
   * Seperator is the seperator that has been used for the salt in the hashes.
   */
  public function getFormFields(): array {
    return [
      Hashlist::HASHLIST_ID => ["type" => "int"],
      "sourceType" => ['type' => 'str', 'choices' => ['paste' => 'Paste', 'import' => 'Import', 'url' => 'URL']],
      "sourceData" => [
        'type' => 'str',
        'openapi_schema' => [
          'type' => 'string',
          'description' => 'The base64 encoded hashes for sourceType paste, a file name in the import directory for import, a URL for url'
        ]
      ],
      "separator" => ['type' => 'str'],
      /* Read with isset() in actionPost(): leaving it out means no overwrite */
      "overwrite" => ['type' => 'int', 'null' => true],
    ];
  }

  public static function getResponse(): array {
    return [
      "totalLines" => 100,
      "newCracked" => 5,
      "alreadyCracked" => 2,
      "invalid" => 1,
      "notFound" => 1,
      "processTime" => 60,
      "tooLongPlaintexts" => 4,
    ];
  }

  /**
   * Endpoint to import cracked hashes into a hashlist.
   * @param $data
   * @return AbstractModel|array|null
   * @throws HTException
   * @throws HttpError
   * @throws HttpErrorException
   * @throws ResourceNotFoundError
   */
  public function actionPost($data): AbstractModel|array|null {
    $hashlist = self::getHashlist($data[Hashlist::HASHLIST_ID]);

    // Cast to processZap compatible upload format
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

    $result = HashlistUtils::processZap($hashlist->getId(), $data["separator"], $data["sourceType"], $dummyPost, [], $this->getCurrentUser(), isset($data["overwrite"]) && intval($data["overwrite"]) == 1);

    return [
      "totalLines" => $result[0],
      "newCracked" => $result[1],
      "alreadyCracked" => $result[2],
      "invalid" => $result[3],
      "notFound" => $result[4],
      "processTime" => $result[5],
      "tooLongPlaintexts" => $result[6],
    ];
  }
}
