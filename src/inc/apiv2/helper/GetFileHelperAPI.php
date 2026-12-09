<?php

namespace Hashtopolis\inc\apiv2\helper;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\models\File;
use Hashtopolis\inc\apiv2\common\AbstractHelperAPI;
use Hashtopolis\inc\apiv2\error\HttpForbidden;
use Hashtopolis\inc\defines\DDirectories;
use Hashtopolis\inc\HTException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Hashtopolis\dba\Factory;
use Hashtopolis\inc\utils\DownloadUtils;
use Middlewares\Utils\HttpErrorException;
use Slim\Exception\HttpNotFoundException;
use Slim\Exception\HttpForbiddenException;

class GetFileHelperAPI extends AbstractHelperAPI {
  public static function getBaseUri(): string {
    return "/api/v2/helper/getFile";
  }

  public static function getAvailableMethods(): array {
    return ['GET'];
  }

  public function getRequiredPermissions(string $method): array {
    return [File::PERM_READ];
  }

  /**
   * getfile is different because it returns actual binary data.
   */
  public static function getResponse(): null {
    return null;
  }

  public static function getBinaryMediaTypes(): array {
    return DownloadUtils::MEDIA_TYPES;
  }

  public static function isDownload(): bool {
    return true;
  }


  /**
   * @param array $data
   * @return AbstractModel|array|null
   * @throws HttpErrorException
   */
  public function actionPost(array $data): AbstractModel|array|null {
    throw new HttpErrorException("GetFile has no POST");
  }

  /**
   * Resolves a file id to its File row, checking that the current user may access it and that the
   * content is actually readable on disk.
   *
   * @throws HTException
   * @throws Exception
   */
  public function validateFile($request, $file_id): File {
    if (!is_numeric($file_id)) {
      throw new HTException("Invalid file id given: " . $file_id);
    }
    $file = Factory::getFileFactory()->get($file_id);
    if (!$file) {
      throw new HttpNotFoundException($request, "No file with id: " . $file_id);
    }
    $accessGroupsUser = $this->getCurrentUserAccessGroupIds();
    if (!in_array($file->getAccessGroupId(), $accessGroupsUser)) {
      throw new HttpForbidden("No access to this file");
    }
    $filename = Factory::getStoredValueFactory()->get(DDirectories::FILES)->getVal() . "/" . $file->getFilename();
    //checks below should never trigger
    if (!file_exists($filename)) {
      throw new HttpNotFoundException($request, "File not found at filesystem");
    }
    if (!is_readable($filename)) {
      throw new HttpForbiddenException($request, "Not allowed to read file");
    }

    return $file;
  }

  /**
   * Description of get params for swagger.
   */
  public function getParamsSwagger(): array {
    return [
      [
        "in" => "query",
        "name" => "file",
        "schema" => [
          "type" => "integer",
          "format" => "int32"
        ],
        "required" => true,
        "example" => 1,
        "description" => "The ID of the file to download."
      ]
    ];
  }

  /**
   * Endpoint to download files
   * @param Request $request
   * @param Response $response
   * @return Response
   * @throws HTException
   * @throws HttpErrorException
   * @throws HttpForbidden
   */
  public function handleGet(Request $request, Response $response): Response {
    $this->preCommon($request);
    $fileParam = $request->getQueryParams()['file'];
    if ($fileParam == null) {
      throw new HttpErrorException("No File query param has been provided");
    }
    $file_id = intval($fileParam);

    $file = $this->validateFile($request, $file_id);
    $filename = Factory::getStoredValueFactory()->get(DDirectories::FILES)->getVal() . "/" . $file->getFilename();

    return $this->startDownload($request, $response, $filename, $file->getChecksum());
  }

  public static function register($app): void {
    $baseUri = GetFileHelperAPI::getBaseUri();

    /* Allow CORS preflight requests */
    $app->options($baseUri, function (Request $request, Response $response): Response {
      return $response;
    });
    $app->get($baseUri, [self::class, 'handleGet']);
  }
}
