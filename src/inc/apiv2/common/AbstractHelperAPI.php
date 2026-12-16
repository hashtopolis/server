<?php

namespace Hashtopolis\inc\apiv2\common;

use Hashtopolis\dba\AbstractModel;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\HttpForbidden;
use Hashtopolis\inc\apiv2\error\InternalError;
use Hashtopolis\inc\HTException;
use InvalidArgumentException;
use JsonException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Exception\HttpForbiddenException;
use Hashtopolis\inc\utils\DownloadUtils;

abstract class AbstractHelperAPI extends AbstractBaseAPI {
  abstract public function actionPost(array $data): AbstractModel|array|null;

  /**
   * Function in order to create swagger documentation. Should return either a map of strings that
   * describes the output ex: ["assign" => "success"] or if the endpoint returns an object it should return
   * the string representation of that object ex: File. If the endpoint returns a list of objects,
   * add "[]" to the name ex: Task[].
   */
  abstract public static function getResponse(): array|string|null;

  /**
   * Override this when the keys in the meta member are dynamic (dates, ids, ...) and a
   * getResponse() example cannot describe them. Return the OpenAPI schema for meta here.
   * The default null means the spec is derived from getResponse() as usual.
   */
  public static function getMetaResponseSchema(): ?array {
    return null;
  }

  /**
   * HTTP methods (e.g. "PATCH") for which this helper answers 204 No Content instead of a
   * document. The spec then documents a 204 without a body for them, see for example
   * CurrentUserHelperAPI::actionPatch.
   */
  public static function getNoContentMethods(): array {
    return [];
  }

  /**
   * The media types of a helper that answers a GET with a file instead of a JSON:API document, empty
   * for the others. The spec describes its 200 response as binary content of these types.
   */
  public static function getBinaryMediaTypes(): array {
    return [];
  }

  /**
   * The fields a method other than GET and POST (e.g. "PATCH") reads from data.attributes of a JSON:API
   * body at the helper's base URI, or null when it reads no body. POST bodies are described from
   * getFormFields(); this is the same field format, so a helper declares only its fields and the spec
   * builder adds the JSON:API document around them. Every field is optional: the ones left out stay
   * unchanged. A field can add schema keywords the field format has no place for under "openapi",
   * e.g. a description or a minimum.
   */
  public static function getRequestBodyFields(string $method): ?array {
    return null;
  }

  /**
   * The fields of getRequestBodyFields() as features keyed by alias, null when the method reads no body.
   */
  final public function getRequestBodyFeatures(string $method): ?array {
    $fields = static::getRequestBodyFields($method);

    if ($fields === null) {
      return null;
    }

    return $this->mapFeatures(self::withFeatureDefaults($fields));
  }

  /**
   * Whether the helper answers through startDownload(), which also serves a byte range (206, or 416
   * for a range it can't serve) and answers 304 when If-None-Match carries the file's ETag.
   */
  public static function isDownload(): bool {
    return false;
  }

  public function getParamsSwagger(): array {
    return [];
  }

  /**
   * Chunk API endpoint specific call to abort chunk
   * @param Request $request
   * @param Response $response
   * @param array $args
   * @return Response
   * @throws HTException
   * @throws HttpError
   * @throws HttpForbidden
   * @throws JsonException
   * @throws ContainerExceptionInterface
   * @throws NotFoundExceptionInterface
   * @throws InternalError
   */
  public function processPost(Request $request, Response $response, array $args): Response {
    /* Required calls for all custom requests */
    $this->preCommon($request);

    /* A missing body is an empty object: helpers without form fields still need no body, and the
       others report their required fields as missing instead of failing on them in actionPost().
       JsonBodyParserMiddleware already refused a JSON body that isn't an object. */
    $data = $request->getParsedBody() ?? [];

    if (!is_array($data)) {
      throw new HttpError("The request body has to be a JSON object of the helper's parameters");
    }

    $allFeatures = $this->getAliasedFeatures();

    // Validate if correct parameters are sent
    $this->validateParameters($data, $allFeatures);

    /* Validate type of parameters */
    $this->validateData($data, $allFeatures);

    /* All creation of object */
    $newObject = $this->actionPost($data);

    /* Successfully executed action of type update/delete */
    if ($newObject == null) {
      return $response->withStatus(204);
    }


    /* Successful executed action of create */
    if (is_object($newObject)) {
      $apiClass = new ($this->container->get('classMapper')->get($newObject::class))($this->container);
      /* Permissions were already checked in preCommon() above, using the helper's own
         requirements. getOneResource() does not check again, which is what we want: a
         POST helper should not need the create permission of the model route. */
      return self::getOneResource($apiClass, $newObject, $request, $response);
    }

    /* A meta response of a helper function */
    return self::getMetaResponse($newObject, $request, $response);
  }

  /**
   * Override-able registering of options
   */
  public static function register(App $app): void {
    $me = static::class;
    $baseUri = $me::getBaseUri();

    /* Allow CORS preflight requests */
    $app->options($baseUri, function (Request $request, Response $response): Response {
      return $response;
    });

    $available_methods = $me::getAvailableMethods();

    if (in_array("GET", $available_methods)) {
      $app->get($baseUri, $me . ':actionGet')->setname($me . ':actionGet');
    }

    if (in_array("POST", $available_methods)) {
      $app->post($baseUri, $me . ':processPost')->setname($me . ':processPost');
    }

    if (in_array("PATCH", $available_methods)) {
      $app->patch($baseUri, $me . ':actionPatch')->setName($me . ':actionPatch');
    }

    if (in_array("DELETE", $available_methods)) {
      $app->delete($baseUri, $me . ':actionDelete')->setName($me . ':actionDelete');
    }
  }

  /**
   * Streams the given file as a download response, handling ETag based caching
   * and partial content (range) requests.
   *
   * @param Request $request
   * @param Response $response
   * @param string $filename Absolute path of the file to stream
   * @param string|null $checksum BLAKE3 checksum of the file, advertised as Repr-Digest when known
   * @return Response
   * @throws HttpForbiddenException
   */
  protected function startDownload(Request $request, Response $response, string $filename, ?string $checksum = null): Response {
    return DownloadUtils::startDownload($request, $response, $filename, null, $checksum);
  }
}
