<?php

namespace Hashtopolis\inc\apiv2\openapi;

use Hashtopolis\inc\apiv2\common\AbstractBaseAPI;
use Hashtopolis\inc\apiv2\common\AbstractHelperAPI;
use ReflectionMethod;

/**
 * Builds the path and component entries for a helper API route by
 * introspecting the helper class (PHPDoc comments, form fields, hand-written
 * swagger params and sample responses).
 */
class HelperApiPathBuilder {
  public function __construct(
    private FeatureTypeMapper $typeMapper,
    private JsonApiFragments $jsonApiFragments
  ) {
  }

  public function addRoute(RouteTarget $target, AbstractHelperAPI $api, array &$paths, array &$components): void {
    $path = $target->pathTemplate;
    $method = $target->httpMethod;
    $apiMethod = $target->methodName;
    $class = $api;

    $name = $class::class;
    $apiMethod = ($apiMethod == "processPost" && $name != "ImportFileHelperAPI") ? "actionPost" : $apiMethod;
    $reflectionApiMethod = new ReflectionMethod($name, $apiMethod);
    $paths[$path][$method]["description"] = $this->parsePhpDoc($reflectionApiMethod->getDocComment());
    $parameters = $class->getCreateValidFeatures();
    $validKeys = AbstractBaseAPI::validParameterKeys($parameters);
    $requiredKeys = AbstractBaseAPI::requiredParameterKeys($parameters);
    $properties = $this->typeMapper->makeProperties(array_intersect_key($parameters, array_flip($validKeys)));

    /**
     * The body schema states what AbstractBaseAPI::validateParameters() enforces:
     * the required keys, and no keys besides the helper's form fields.
     */
    $components[$name] = [
      "type" => "object",
      "properties" => $properties,
      "additionalProperties" => false,
    ];

    if (count($requiredKeys) > 0) {
      $components[$name]["required"] = array_values($requiredKeys);
    }

    /**
     * Helpers run behind the same authentication and permission checks as the
     * model routes and resolve the objects they act on, so they answer the same
     * errors.
     */
    $paths[$path][$method]["responses"] = $this->jsonApiFragments->commonErrorResponses();
    $paths[$path][$method]["responses"]["404"] = $this->jsonApiFragments->problemResponse("Not Found");

    if ($method == "post") {
      $reflectionMethodFormFields = new ReflectionMethod($name, "getFormFields");
      $bodyDescription = $this->parsePhpDoc($reflectionMethodFormFields->getDocComment());
      /**
       * A helper takes a flat map of its form fields, not a JSON:API document,
       * so its request body is plain application/json. A missing body counts as
       * an empty object, so the body is only required when a field is.
       */
      $paths[$path][$method]["requestBody"] = [
        "description" => $bodyDescription,
        "required" => count($requiredKeys) > 0,
        "content" => [
          "application/json" => [
            "schema" => [
              '$ref' => "#/components/schemas/" . $name
            ],
          ]
        ]
      ];
    }
    else if ($method != "get" && ($bodyFeatures = $class->getRequestBodyFeatures(strtoupper($method))) !== null) {
      /* A helper that handles this method itself declares the fields of its body; the document around them is the same for all */
      $bodyName = $name . ucfirst($method);
      $components[$bodyName] = $this->jsonApiFragments->buildHelperBody($this->bodyProperties($bodyFeatures));
      $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody("#/components/schemas/" . $bodyName);
    }
    else if ($method == "get") {
      $paths[$path][$method]["parameters"] = $class->getParamsSwagger();

      if ($class::isDownload()) {
        array_push($paths[$path][$method]["parameters"], ...$this->downloadHeaderParameters());
      }
    }

    /* A method that answers 204 No Content has no response body to describe. */
    $noContentMethods = array_map('strtolower', $class::getNoContentMethods());
    if (in_array($method, $noContentMethods, true)) {
      $paths[$path][$method]["responses"]["204"] = ["description" => "No content"];
      return;
    }

    /* A helper that answers a GET with a file has no JSON:API document to describe */
    $binaryMediaTypes = $class::getBinaryMediaTypes();

    if ($method == "get" && count($binaryMediaTypes) > 0) {
      foreach ($this->binaryResponses($binaryMediaTypes, $class::isDownload()) as $status => $binaryResponse) {
        $paths[$path][$method]["responses"][$status] = $binaryResponse;
      }

      return;
    }

    $request_response = $class->getResponse();
    $metaResponseSchema = $class::getMetaResponseSchema();
    $ref = null;
    if ($metaResponseSchema !== null) {
      $components[$name . "Response"] = $this->jsonApiFragments->buildMetaSchemaResponse($metaResponseSchema);
      $ref = "#/components/schemas/" . $name . "Response";
    }
    else if (is_array($request_response)) {
      $components[$name . "Response"] = $this->jsonApiFragments->buildMetaResponse(
        $this->typeMapper->mapToProperties($request_response)
      );
      $ref = "#/components/schemas/" . $name . "Response";
    }
    else if (is_string($request_response)) {
      /**
       * A "Model[]" declaration marks a helper that answers with a list of
       * resource objects. GET helpers hand-assemble their document (jsonapi
       * and data only), while the write helpers answer through
       * AbstractBaseAPI::getOneResource and so share the model routes' single
       * resource document.
       */
      $isList = str_ends_with($request_response, '[]');
      $model = $isList ? substr($request_response, 0, -2) : $request_response;
      if ($method == "get") {
        $components[$name . "Response"] = $this->jsonApiFragments->buildHelperResourceResponse(
          "#/components/schemas/" . $model . "ResourceObject",
          $isList
        );
        $ref = "#/components/schemas/" . $name . "Response";
      }
      else {
        $ref = "#/components/schemas/" . $model . "SingleResponse";
      }
    }
    else if ($name == "ImportFileHelperAPI") {
      //ImportFileHelperAPI is hardcoded, because its different than other helpers.
      return;
    }
    if (isset($ref)) {
      $paths[$path][$method]["responses"]["200"] = $this->jsonApiFragments->jsonApiResponse("successful operation", $ref);
    }
    else {
      $paths[$path][$method]["responses"]["200"] = [
        "description" => "successful operation",
      ];
    }
  }

  /**
   * The responses of a helper that answers with a file. A download (DownloadUtils::startDownload())
   * also answers a byte range, a range it can't serve and an unchanged file.
   *
   * @param string[] $mediaTypes
   * @return array<int, array> status code => response (PHP turns numeric string keys into ints)
   */
  private function binaryResponses(array $mediaTypes, bool $isDownload): array {
    $content = [];
    foreach ($mediaTypes as $mediaType) {
      $content[$mediaType] = ["schema" => ["type" => "string", "format" => "binary"]];
    }

    $responses = ["200" => ["description" => "The file", "content" => $content]];
    if ($isDownload) {
      $etag = ["description" => "Identifies this version of the file, for If-None-Match", "schema" => ["type" => "string"]];
      $contentRange = ["description" => "The byte range sent, e.g. `bytes 0-1023/4096`", "schema" => ["type" => "string"]];
      $fileRange = ["description" => "The range of the whole file, `bytes 0-<last byte>/<size>`", "schema" => ["type" => "string"]];
      $responses["200"]["headers"] = ["Content-Range" => $contentRange, "ETag" => $etag];
      $responses["206"] = [
        "description" => "The requested byte range of the file",
        "content" => $content,
        "headers" => ["Content-Range" => $contentRange, "ETag" => $etag]
      ];
      $responses["304"] = ["description" => "The file is unchanged: If-None-Match carries its ETag"];
      $responses["416"] = [
        "description" => "The Range header can't be served: several ranges, a malformed or empty range, or one that starts past the end of the file",
        "headers" => ["Content-Range" => $fileRange]
      ];
    }

    return $responses;
  }

  /**
   * The properties of a helper body: the type of each field, plus the schema keywords it adds under "openapi".
   */
  private function bodyProperties(array $features): array {
    $properties = $this->typeMapper->makeProperties($features);
    foreach ($features as $alias => $feature) {
      $properties[$alias] = array_merge($properties[$alias], $feature['openapi'] ?? []);
    }

    return $properties;
  }

  /**
   * The request headers DownloadUtils::startDownload() reads.
   */
  private function downloadHeaderParameters(): array {
    return [
      [
        "name" => "Range",
        "in" => "header",
        "required" => false,
        "schema" => ["type" => "string"],
        "description" => "A single byte range to download: `bytes=<start>-<end>`, `bytes=<start>-` or `bytes=-<suffix length>`. A range that ends past the file is cut at its end.",
        "example" => "bytes=0-1023"
      ],
      [
        "name" => "If-None-Match",
        "in" => "header",
        "required" => false,
        "schema" => ["type" => "string"],
        "description" => "The ETag of a previous download; the answer is 304 without a body when the file is unchanged"
      ]
    ];
  }

  private function parsePhpDoc($doc): string {
    $cleanedDoc = preg_replace([
      '/^\/\*\*/',   // Remove opening /**
      '/\*\/$/',      // Remove closing */
      '/^\s*\*\s?/m'  // Remove leading * on each line
    ], '', $doc);
    //annotation lines (@param, @return, @throws, ...) document the PHP signature, not the endpoint
    $prose = array_filter(
      array_map('rtrim', explode("\n", $cleanedDoc)),
      fn($line) => !str_starts_with(ltrim($line), '@')
    );
    //markdown friendly line end
    return str_replace("\n", "<br />", trim(implode("\n", $prose)));
  }
}
