<?php

namespace Hashtopolis\inc\apiv2\openapi;

use DI\Container;
use Hashtopolis\inc\apiv2\common\AbstractBaseAPI;
use Hashtopolis\inc\apiv2\common\AbstractHelperAPI;
use Hashtopolis\inc\apiv2\common\AbstractModelAPI;
use Hashtopolis\inc\apiv2\common\ApiRegistry;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\HttpForbidden;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * Structural invariants of the full spec generated from all registered API
 * classes (raw and sanitized variant). This is intentionally not a comparison
 * against a full-document fixture: it asserts the properties every valid
 * spec revision must have, so it stays green across legitimate API changes.
 */
final class FullSpecTest extends TestCase {
  private static array $raw;
  private static array $sanitized;

  public static function setUpBeforeClass(): void {
    self::$raw = (new SpecBuilder())->buildForApiClasses(ApiRegistry::allApiClasses());
    // Round-trip through JSON so stdClass values become arrays and the walk
    // below only has to deal with arrays.
    self::$sanitized = json_decode(
      json_encode((new SpecSanitizer())->sanitize(self::$raw), JSON_THROW_ON_ERROR),
      true
    );
  }

  public function testSpecsDeclareOpenApi310AndEncodeAsJson(): void {
    $this->assertSame('3.1.0', self::$raw['openapi']);
    $this->assertSame('3.1.0', self::$sanitized['openapi']);
    $this->assertJson(json_encode(self::$raw, JSON_THROW_ON_ERROR));
  }

  /**
   * The document identifies the API and the terms it is served under, which
   * the builder states once for both variants.
   */
  public function testInfoIdentifiesTheApiAndItsLicense(): void {
    foreach (['raw' => self::$raw, 'sanitized' => self::$sanitized] as $variant => $spec) {
      $this->assertSame('Hashtopolis API', $spec['info']['title'], $variant);
      $this->assertSame('Hashtopolis REST API', $spec['info']['description'], $variant);
      $this->assertSame('https://github.com/hashtopolis/server', $spec['info']['contact']['url'], $variant);
      $this->assertSame('GPL-3.0', $spec['info']['license']['name'], $variant);
      $this->assertSame(
        'https://github.com/hashtopolis/server/blob/master/LICENSE.txt',
        $spec['info']['license']['url'],
        $variant
      );
    }
  }

  /**
   * Paths are OpenAPI path templates from the moment they are built, so no
   * Slim regex constraint may survive into either variant.
   */
  public function testPathsCarryNoRouteConstraints(): void {
    foreach (['raw' => self::$raw, 'sanitized' => self::$sanitized] as $variant => $spec) {
      foreach (array_keys($spec['paths']) as $path) {
        $this->assertStringNotContainsString(':', $path, "Route constraint in $variant spec: $path");
      }
    }
  }

  public function testExpectedCoverage(): void {
    $this->assertGreaterThanOrEqual(160, count(self::$sanitized['paths']));
    $this->assertGreaterThanOrEqual(200, count(self::$sanitized['components']['schemas']));
  }

  public function testAllRefsResolve(): void {
    foreach (['raw' => self::$raw, 'sanitized' => self::$sanitized] as $variant => $spec) {
      $refs = [];
      $this->collectRefs($spec, $refs);
      $this->assertNotEmpty($refs);
      foreach ($refs as $ref) {
        $this->assertStringStartsWith('#/components/schemas/', $ref, "Unexpected ref format in $variant spec: $ref");
        $name = substr($ref, strlen('#/components/schemas/'));
        $this->assertArrayHasKey($name, $spec['components']['schemas'], "Dangling ref in $variant spec: $ref");
      }
    }
  }

  public function testSanitizedSchemasHaveNoBackslashNames(): void {
    foreach (array_keys(self::$sanitized['components']['schemas']) as $name) {
      $this->assertStringNotContainsString('\\', $name);
    }
  }

  public function testSanitizedOperationsAreComplete(): void {
    $operationIds = [];
    foreach (self::$sanitized['paths'] as $path => $pathItem) {
      foreach ($pathItem as $method => $operation) {
        $this->assertIsArray($operation, "$method $path");
        $this->assertArrayHasKey('operationId', $operation, "$method $path");
        $this->assertArrayHasKey('summary', $operation, "$method $path");
        $this->assertArrayHasKey('security', $operation, "$method $path");
        $this->assertNotEmpty($operation['tags'] ?? [], "$method $path");
        $operationIds[] = $operation['operationId'];

        $has2xx = false;
        foreach (array_keys($operation['responses'] ?? []) as $code) {
          if (str_starts_with((string)$code, '2')) {
            $has2xx = true;
          }
        }
        $this->assertTrue($has2xx, "No 2xx response on $method $path");
      }
    }
    $this->assertSame($operationIds, array_unique($operationIds), 'operationIds are not unique');
  }

  public function testGlobalTagsAreBuilt(): void {
    $this->assertNotEmpty(self::$sanitized['tags']);
    $tagNames = array_column(self::$sanitized['tags'], 'name');
    $this->assertContains('Helpers', $tagNames);
    $this->assertContains('Login', $tagNames);
  }

  public function testAuthTokenEndpointUsesBasicAuth(): void {
    $post = self::$sanitized['paths']['/api/v2/auth/token']['post'];
    $this->assertSame([['basicAuth' => []]], $post['security']);
    /* token.routes.php answers 201 with a plain JSON body, it is not a JSON:API route */
    $this->assertSame('#/components/schemas/Token', $post['responses']['201']['content']['application/json']['schema']['$ref']);
    $this->assertArrayNotHasKey('200', $post['responses']);
  }

  /**
   * Every JSON:API payload is served as application/vnd.api+json and every
   * error as an RFC 7807 problem document, matching what the API sends.
   */
  public function testMediaTypesMatchWhatTheApiSends(): void {
    foreach (self::$sanitized['paths'] as $path => $pathItem) {
      if (!str_starts_with($path, '/api/v2/ui/')) {
        continue;
      }
      foreach ($pathItem as $method => $operation) {
        foreach ($operation['responses'] ?? [] as $code => $response) {
          $mediaTypes = array_keys($response['content'] ?? []);
          if ($mediaTypes === []) {
            continue;
          }
          $expected = ((int)$code >= 400) ? 'application/problem+json' : 'application/vnd.api+json';
          $this->assertSame([$expected], $mediaTypes, "$method $path response $code");
        }
        if (isset($operation['requestBody']['content'])) {
          $this->assertSame(
            ['application/vnd.api+json'],
            array_keys($operation['requestBody']['content']),
            "$method $path request body"
          );
        }
      }
    }
  }

  /**
   * obj2Resource puts the self link and the relationships inside the resource
   * object, not next to it in the document.
   */
  public function testResourceObjectsCarryLinksAndRelationships(): void {
    $data = self::$sanitized['components']['schemas']['AccessGroupResponse']['properties']['data'];
    $this->assertArrayHasKey('self', $data['properties']['links']['properties']);
    $this->assertArrayHasKey('userMembers', $data['properties']['relationships']['properties']);
    $this->assertArrayNotHasKey(
      'relationships',
      self::$sanitized['components']['schemas']['AccessGroupResponse']['properties'],
      'relationships belong to the resource object, not to the document'
    );
  }

  /**
   * A helper body is checked by AbstractBaseAPI::validateParameters(): unknown keys are refused
   * and every key that is not nullable is required. Its schema has to say the same, for every
   * helper, so generated clients don't send bodies the API rejects.
   */
  public function testHelperBodiesStateWhatValidationEnforces(): void {
    $schemas = self::$sanitized['components']['schemas'];

    $helpers = [];
    foreach (ApiRegistry::allApiClasses() as $class) {
      if (is_subclass_of($class, AbstractHelperAPI::class)) {
        $helpers[(new ReflectionClass($class))->getShortName()] = $class;
      }
    }

    $checked = 0;
    foreach (self::$sanitized['paths'] as $path => $operations) {
      $ref = $operations['post']['requestBody']['content']['application/json']['schema']['$ref'] ?? null;

      if (!str_starts_with($path, '/api/v2/helper/') || $ref === null) {
        continue;
      }

      $name = substr($ref, strlen('#/components/schemas/'));
      $features = (new ReflectionClass($helpers[$name]))->newInstanceWithoutConstructor()->getAliasedFeatures();
      $body = $schemas[$name];

      $requiredKeys = AbstractBaseAPI::requiredParameterKeys($features);
      $this->assertFalse($body['additionalProperties'], "$name body allows unknown keys");
      $this->assertEqualsCanonicalizing(AbstractBaseAPI::validParameterKeys($features), array_keys($body['properties']), "$name body properties");
      $this->assertEqualsCanonicalizing($requiredKeys, $body['required'] ?? [], "$name body required keys");
      $this->assertSame(count($requiredKeys) > 0, $operations['post']['requestBody']['required'], "$name body is required exactly when one of its fields is");

      $checked++;
    }

    $this->assertGreaterThan(20, $checked);
  }

  /**
   * Every helper GET answers with something: a JSON:API document, or a file of the media types the
   * helper declares with getBinaryMediaTypes(). A download (DownloadUtils::startDownload()) also
   * answers ranges and conditional requests, which it reads from the Range and If-None-Match headers.
   */
  public function testHelperGetsDescribeWhatTheyAnswer(): void {
    $paths = self::$sanitized['paths'];

    foreach ($paths as $path => $operations) {
      if (str_starts_with($path, '/api/v2/helper/') && isset($operations['get'])) {
        $this->assertNotEmpty($operations['get']['responses']['200']['content'] ?? [], "GET $path documents a 200 without content");
      }
    }

    $binary = 0;
    foreach (ApiRegistry::HELPER_API_CLASSES as $class) {
      $mediaTypes = $class::getBinaryMediaTypes();

      if (count($mediaTypes) === 0) {
        continue;
      }

      $get = $paths[$class::getBaseUri()]['get'];
      $content = $get['responses']['200']['content'];

      $this->assertEqualsCanonicalizing($mediaTypes, array_keys($content), "$class 200 media types");

      foreach ($content as $mediaType => $body) {
        $this->assertSame(['type' => 'string', 'format' => 'binary'], $body['schema'], "$class $mediaType");
      }

      if ($class::isDownload()) {
        $this->assertSame(array_keys($content), array_keys($get['responses']['206']['content']), "$class 206");
        $this->assertArrayHasKey('304', $get['responses'], $class);
        $this->assertArrayHasKey('416', $get['responses'], $class);
        $this->assertSame(['Content-Range', 'ETag'], array_keys($get['responses']['200']['headers']), "$class 200 headers");
        $this->assertSame(['Content-Range', 'ETag'], array_keys($get['responses']['206']['headers']), "$class 206 headers");
        $this->assertSame(['Content-Range'], array_keys($get['responses']['416']['headers']), "$class 416 headers");
        $this->assertContains('Range', array_column($get['parameters'], 'name'), $class);
        $this->assertContains('If-None-Match', array_column($get['parameters'], 'name'), $class);
      }

      $binary++;
    }

    $this->assertSame(3, $binary, 'getFile, getAgentBinary and getTaskProgressImage answer with files');
  }

  /**
   * A helper that handles a method other than GET and POST itself and reads a body declares its fields
   * with getRequestBodyFields(), and the spec documents exactly those fields, keyed by alias, under
   * data.attributes of a required JSON:API body, with the schema a field states under openapi_schema,
   * e.g. PATCH /helper/currentUser.
   */
  public function testHelperBodiesOfOtherMethodsAreDocumented(): void {
    $checked = 0;
    foreach (ApiRegistry::HELPER_API_CLASSES as $class) {
      foreach ($class::getAvailableMethods() as $method) {
        $fields = in_array(strtoupper($method), ['GET', 'POST'], true) ? null : $class::getRequestBodyFields(strtoupper($method));

        if ($fields === null) {
          continue;
        }

        $operation = self::$sanitized['paths'][$class::getBaseUri()][strtolower($method)];

        $this->assertArrayHasKey('requestBody', $operation, "$method {$class::getBaseUri()} documents no body");

        $ref = $operation['requestBody']['content']['application/vnd.api+json']['schema']['$ref'];
        $documented = self::$sanitized['components']['schemas'][substr($ref, strlen('#/components/schemas/'))];
        $data = $documented['properties']['data'];
        $attributes = $data['properties']['attributes']['properties'];
        $aliases = array_map(fn(string $key) => $fields[$key]['alias'] ?? $key, array_keys($fields));

        $this->assertTrue($operation['requestBody']['required'], "$method {$class::getBaseUri()} body is required");
        $this->assertSame(['data'], $documented['required'], "$method {$class::getBaseUri()} requires data");
        $this->assertSame(['attributes'], $data['required'], "$method {$class::getBaseUri()} requires only data.attributes");
        $this->assertSame($aliases, array_keys($attributes), "$method {$class::getBaseUri()} body fields");

        foreach ($fields as $key => $field) {
          if (isset($field['openapi_schema'])) {
            $alias = $field['alias'] ?? $key;
            $this->assertSame($field['openapi_schema'], $attributes[$alias], "$method {$class::getBaseUri()} $alias schema");
          }
        }

        $checked++;
      }
    }

    $this->assertGreaterThan(0, $checked, 'no helper declares a body for a method other than POST');
  }

  /**
   * AbstractModelAPI::post() fills in getCreateDefaults() and then validates the attributes of a create
   * against getAllPostParameters(). Every <Model>Create schema has to say the same.
   */
  public function testCreateBodiesStateWhatValidationEnforces(): void {
    $schemas = self::$sanitized['components']['schemas'];
    $checked = 0;

    foreach (ApiRegistry::allApiClasses() as $class) {
      if (!is_subclass_of($class, AbstractModelAPI::class)) {
        continue;
      }

      $reflection = new ReflectionClass($class);
      $name = substr($reflection->getShortName(), 0, -strlen('API')) . 'Create';

      if (!isset($schemas[$name])) {
        continue;
      }

      $api = $reflection->newInstanceWithoutConstructor();
      $features = $api->getAllPostParameters($api->getAliasedFeatures());
      $attributes = $schemas[$name]['properties']['data']['properties']['attributes'];

      $this->assertEqualsCanonicalizing(AbstractBaseAPI::validParameterKeys($features), array_keys($attributes['properties']), "$name attributes");
      $this->assertEqualsCanonicalizing($class::requiredCreateKeys($features), $attributes['required'] ?? [], "$name required attributes");

      /* An attribute with a create default is optional without being nullable */
      foreach ($class::getCreateDefaults() as $alias => $default) {
        $property = $attributes['properties'][$alias] ?? null;
        $type = ['boolean' => 'boolean', 'integer' => 'integer', 'string' => 'string', 'double' => 'number'][gettype($default)] ?? gettype($default);

        $this->assertNotNull($property, "$name.$alias has a create default but is no create attribute");
        $this->assertSame($default, $property['default'] ?? null, "$name.$alias default");
        $this->assertSame($type, $property['type'] ?? null, "$name.$alias default has the type of the attribute, which must not be nullable");
      }

      $checked++;
    }

    $creates = array_filter(array_keys($schemas), fn(string $schema) => str_ends_with($schema, 'Create'));

    $this->assertSame(count($creates), $checked, 'every Create schema belongs to a model API class');
  }

  /**
   * AbstractModelAPI::patchOne refuses a body without data.id, and one whose id is
   * not the object in the path. A create leaves the id to the server.
   */
  public function testUpdatesNameTheObjectTheyChangeAndCreatesDoNot(): void {
    $schemas = self::$sanitized['components']['schemas'];
    $creates = array_filter(array_keys($schemas), fn(string $name) => str_ends_with($name, 'Create'));

    /* Helper bodies (e.g. CurrentUserHelperAPIPatch) are not resource updates */
    $helperBodies = [];
    foreach (ApiRegistry::HELPER_API_CLASSES as $class) {
      foreach ($class::getAvailableMethods() as $method) {
        if (!in_array(strtoupper($method), ['GET', 'POST'], true) && $class::getRequestBodyFields(strtoupper($method)) !== null) {
          $helperBodies[] = (new ReflectionClass($class))->getShortName() . ucfirst(strtolower($method));
        }
      }
    }

    $patches = array_filter(array_keys($schemas), fn(string $name) => str_ends_with($name, 'Patch') && !in_array($name, $helperBodies, true));

    $this->assertNotEmpty($patches);
    $this->assertNotEmpty($creates);

    foreach ($patches as $name) {
      $data = $schemas[$name]['properties']['data'];

      $this->assertSame(['type', 'id', 'attributes'], $data['required'], "$name has to require data.id");
      $this->assertSame('integer', $data['properties']['id']['type'], "$name.data.id");
    }

    foreach ($creates as $name) {
      $data = $schemas[$name]['properties']['data'];

      $this->assertArrayNotHasKey('id', $data['properties'], "$name must not declare data.id");
    }
  }

  /**
   * obj2Resource answers the primary key of the model as it comes from the
   * database, so every id is described as an integer. Covers resource objects,
   * relationship linkage, included resources and the write envelopes at once.
   */
  public function testEveryResourceIdIsDeclaredAsTheRuntimeAnswersIt(): void {
    $offenders = [];
    $this->collectIdSchemas(self::$sanitized['components']['schemas'], '', $offenders);
    $this->assertSame([], $offenders, 'Resource ids must be declared as integer');
  }

  private function collectIdSchemas(array $node, string $path, array &$offenders): void {
    foreach ($node as $key => $value) {
      if (!is_array($value)) {
        continue;
      }
      /**
       * An "id" sibling of a "type" holding a const is a resource identifier;
       * that pairing is what distinguishes it from an "id" attribute of a model.
       */
      if ($key === 'properties' && isset($value['id']['type'], $value['type']['const'])) {
        if ($value['id']['type'] !== 'integer') {
          $offenders[] = "$path.id declares {$value['id']['type']}";
        }
      }
      $this->collectIdSchemas($value, $path === '' ? (string)$key : "$path.$key", $offenders);
    }
  }

  /**
   * AbstractModelAPI::getManyResources() sorts every paginated list by the comma separated
   * "sort" parameter, so each list documents it, serialized the way the server splits it.
   */
  public function testEveryPaginatedListDeclaresSort(): void {
    $lists = 0;

    foreach (self::$sanitized['paths'] as $path => $operations) {
      $parameters = array_column($operations['get']['parameters'] ?? [], null, 'name');

      if (!isset($parameters['page[size]'])) {
        continue;
      }

      $this->assertArrayHasKey('sort', $parameters, "$path does not declare sort");
      $this->assertSame('query', $parameters['sort']['in'], $path);
      $this->assertSame('form', $parameters['sort']['style'], $path);
      $this->assertFalse($parameters['sort']['explode'], $path);
      $this->assertSame(['type' => 'array', 'items' => ['type' => 'string']], $parameters['sort']['schema'], $path);

      $lists++;
    }

    $this->assertGreaterThan(20, $lists);
  }

  /**
   * /{id}/<relationship> answers with the related resource's handler, so it takes that resource's
   * query parameters: those of a paginated list for a to-many relationship, include for a to-one.
   * The relationship route (/relationships/) reads no query parameters.
   */
  public function testRelatedRoutesDeclareTheParametersOfTheRelatedResource(): void {
    $counts = ['to-many' => 0, 'to-one' => 0, 'relationship' => 0];
    $listParameters = ['id', 'page[after]', 'page[before]', 'page[size]', 'filter', 'sort', 'include'];

    foreach (self::$sanitized['paths'] as $path => $operations) {
      if (!isset($operations['get']) || preg_match('#^/api/v2/ui/[a-zA-Z]+/\{id\}/(relationships/)?[a-zA-Z]+$#', $path) !== 1) {
        continue;
      }

      $names = array_column($operations['get']['parameters'], 'name');
      $ref = $operations['get']['responses']['200']['content']['application/vnd.api+json']['schema']['$ref'];

      if (str_contains($path, '/relationships/')) {
        $this->assertSame(['id'], $names, $path);
        $counts['relationship']++;
      }
      else if (str_ends_with($ref, 'ListResponse')) {
        $this->assertSame($listParameters, array_slice($names, 0, count($listParameters)), $path);
        $counts['to-many']++;
      }
      else {
        $this->assertSame(['id', 'include'], array_slice($names, 0, 2), $path);
        $this->assertSame([], array_filter(array_slice($names, 2), fn(string $name) => !str_starts_with($name, 'aggregate[')), $path);
        $counts['to-one']++;
      }
    }

    foreach ($counts as $kind => $count) {
      $this->assertGreaterThan(0, $count, "no $kind routes found");
    }
  }

  /**
   * Apart from the id in its path, /{id}/<relationship> takes exactly the query parameters of the
   * related resource's own route: its collection route for a to-many relationship, its /{id} route for
   * a to-one. Comparing the whole parameters also checks that include, filter and the examples describe
   * the related resource, not the one in the path.
   */
  public function testRelatedRoutesTakeTheQueryParametersOfTheRelatedResourcesOwnRoute(): void {
    $ownRoutes = [];
    foreach (self::$sanitized['paths'] as $path => $operations) {
      if (isset($operations['get']) && preg_match('#^/api/v2/ui/[a-zA-Z]+(/\{id\})?$#', $path) === 1) {
        $ownRoutes[$this->responseRef($operations['get'])] = $this->queryParameters($operations['get']);
      }
    }

    $checked = 0;
    foreach (self::$sanitized['paths'] as $path => $operations) {
      if (!isset($operations['get']) || preg_match('#^/api/v2/ui/[a-zA-Z]+/\{id\}/[a-zA-Z]+$#', $path) !== 1) {
        continue;
      }

      $ref = $this->responseRef($operations['get']);

      $this->assertArrayHasKey($ref, $ownRoutes, "$path answers $ref, which no route of its own answers");
      $this->assertEquals($ownRoutes[$ref], $this->queryParameters($operations['get']), $path);

      $checked++;
    }

    $this->assertGreaterThan(50, $checked);
  }

  private function responseRef(array $operation): string {
    return $operation['responses']['200']['content']['application/vnd.api+json']['schema']['$ref'];
  }

  private function queryParameters(array $operation): array {
    return array_values(array_filter($operation['parameters'] ?? [], fn(array $parameter) => $parameter['in'] === 'query'));
  }

  /**
   * patchToOneRelationshipLink() writes the relationship's key on the model,
   * with the checks of isAllowedToMutate(). The spec documents a to-one PATCH
   * only where those checks can pass, and lets it send null data only where
   * they let the key be set to NULL. Like the handler and the spec builder, it
   * reads the relation's relationKey; if the handler ever writes the relation's
   * key instead, all three have to change together.
   */
  public function testToOnePatchesAreDocumentedWhereTheRuntimeAcceptsThem(): void {
    $paths = self::$sanitized['paths'];
    $schemas = self::$sanitized['components']['schemas'];

    $checked = 0;
    $documented = 0;
    foreach (ApiRegistry::allApiClasses() as $class) {
      if (!is_subclass_of($class, AbstractModelAPI::class)) {
        continue;
      }

      $api = (new ReflectionClass($class))->newInstanceWithoutConstructor();
      $features = (new ReflectionMethod($api, 'getFeatures'))->invoke($api);

      foreach ($class::getToOneRelationships() as $relation => $config) {
        $path = $class::getBaseUri() . "/{id}/relationships/$relation";
        $operation = $paths[$path]['patch'] ?? null;
        $checked++;

        $isWritable = !($config['readonly'] ?? false) && $this->runtimeAllowsMutation($api, $features, $config['relationKey'], false);
        $this->assertArrayHasKey('get', $paths[$path] ?? [], "GET $path is documented, so the path is right");
        $this->assertSame($isWritable, $operation !== null, "PATCH $path");

        if ($operation === null) {
          continue;
        }

        $ref = $operation['requestBody']['content']['application/vnd.api+json']['schema']['$ref'];
        $data = $schemas[substr($ref, strlen('#/components/schemas/'))]['properties']['data'];
        $documented++;

        $acceptsNull = in_array(['type' => 'null'], $data['oneOf'] ?? [], true);
        $this->assertSame($this->runtimeAllowsMutation($api, $features, $config['relationKey'], true), $acceptsNull, "PATCH $path null data");
      }
    }

    $this->assertGreaterThan(20, $checked, 'to-one relationships checked');
    $this->assertGreaterThan(0, $documented, 'writable to-one relationships documented');
  }

  private function runtimeAllowsMutation(AbstractModelAPI $api, array $features, string $key, bool $toNull): bool {
    try {
      (new ReflectionMethod($api, 'isAllowedToMutate'))->invoke($api, $features, $key, $toNull);
    }
    catch (HttpError | HttpForbidden) {
      return false;
    }

    return true;
  }

  public function testCountRouteReportsTheCountUnderMeta(): void {
    $get = self::$sanitized['paths']['/api/v2/ui/accessgroups/count']['get'];
    $this->assertSame(
      '#/components/schemas/AccessGroupCountResponse',
      $get['responses']['200']['content']['application/vnd.api+json']['schema']['$ref']
    );
    $countSchema = self::$sanitized['components']['schemas']['AccessGroupCountResponse'];
    $this->assertArrayHasKey('count', $countSchema['properties']['meta']['properties']);
    /* Counting takes filters, not pagination */
    $parameterNames = array_column($get['parameters'], 'name');
    $this->assertSame(['filter', 'include_total'], $parameterNames);
  }

  public function testKnownShapeSpotChecks(): void {
    $schemas = self::$sanitized['components']['schemas'];

    // Config attributes use the schema override (oneOf over config value types)
    $this->assertArrayHasKey(
      'oneOf',
      $schemas['ConfigResponse']['properties']['data']['properties']['attributes']
    );

    // Nullable integer field rendered as 3.1 type array
    $agentAttributes = $schemas['AgentResponse']['properties']['data']['properties']['attributes']['properties'];
    $this->assertSame(['integer', 'null'], $agentAttributes['userId']['type']);

    // Integer enum rendered as oneOf with const + title
    $this->assertSame(0, $agentAttributes['ignoreErrors']['oneOf'][0]['const']);
    $this->assertArrayHasKey('title', $agentAttributes['ignoreErrors']['oneOf'][0]);
    $this->assertSame(
      [0 => 'Linux', 1 => 'Windows', 2 => 'macOS'],
      array_column($agentAttributes['os']['oneOf'], 'title', 'const')
    );

    // A string enum names its values the same way
    $notificationSetting = $schemas['NotificationSettingResponse']['properties']['data']['properties']['attributes'];
    $this->assertContains(
      'taskComplete',
      array_column($notificationSetting['properties']['action']['oneOf'], 'const')
    );

    // A notification not tied to an object reports objectId as null, so the
    // attribute is present but nullable
    $this->assertSame(['integer', 'null'], $notificationSetting['properties']['objectId']['type']);
    $this->assertContains('objectId', $notificationSetting['required']);

    // Multi-expandable models get a discriminated union in "included"
    $this->assertSame(
      ['propertyName' => 'type'],
      $schemas['AgentResponse']['properties']['included']['items']['discriminator']
    );

    // A GET helper answers with the resource objects of the model it returns
    // inside the slim helper envelope: jsonapi and data, no links and no meta
    $this->assertSame(
      '#/components/schemas/GetUserPermissionHelperAPIResponse',
      self::$sanitized['paths']['/api/v2/helper/getUserPermission']['get']['responses']['200']['content']['application/vnd.api+json']['schema']['$ref']
    );
    $userPermissionResponse = $schemas['GetUserPermissionHelperAPIResponse'];
    $this->assertSame(['jsonapi', 'data'], $userPermissionResponse['required']);
    $this->assertSame(
      ['$ref' => '#/components/schemas/GlobalPermissionGroupResourceObject'],
      $userPermissionResponse['properties']['data']
    );

    // currentUser PATCH answers 204 No Content, so it has no 200 body
    $this->assertSame(
      ['description' => 'No content'],
      self::$sanitized['paths']['/api/v2/helper/currentUser']['patch']['responses']['204']
    );
    $this->assertArrayNotHasKey(
      '200',
      self::$sanitized['paths']['/api/v2/helper/currentUser']['patch']['responses']
    );
  }

  /**
   * Every option offered by getAggregateFieldsets() has to be declared in
   * getAggregateFeatures(), or a client asking for the aggregate receives an
   * attribute the document does not describe. Aggregates are only produced on
   * request, so they belong in "properties" but never in "required".
   */
  public function testAggregateFieldsetsAreDocumented(): void {
    $container = new Container();
    $checked = 0;

    foreach (ApiRegistry::MODEL_API_CLASSES as $apiClass) {
      $fieldsets = (new $apiClass($container))->getAggregateFieldsets();
      if (count($fieldsets) === 0) {
        continue;
      }
      $declared = $apiClass::getAggregateFeatures();
      $nameParts = explode('\\', $apiClass);
      $name = substr(end($nameParts), 0, -3); // Remove "API" suffix

      $this->assertArrayHasKey($name . 'Response', self::$sanitized['components']['schemas']);
      $attributes = self::$sanitized['components']['schemas'][$name . 'Response']['properties']['data']['properties']['attributes'];
      /* An attributes override offers a choice of shapes, any of which can carry an aggregate */
      $branches = $attributes['oneOf'] ?? [$attributes];

      foreach ($fieldsets as $fieldset) {
        foreach (array_keys($fieldset) as $field) {
          $this->assertArrayHasKey($field, $declared, "$apiClass offers aggregate '$field' but does not declare it in getAggregateFeatures()");
          $this->assertSame($field, $declared[$field]['alias'], "Aggregate '$field' of $apiClass is declared under a different alias");
          foreach ($branches as $branch) {
            $this->assertArrayHasKey($field, $branch['properties'], "Aggregate '$field' missing from {$name}Response");
            $this->assertNotContains($field, $branch['required'] ?? [], "Aggregate '$field' is only returned on request, so it must not be required in {$name}Response");
          }
          $checked++;
        }
      }
    }

    $this->assertGreaterThanOrEqual(25, $checked, 'Expected the registered APIs to offer aggregates');
  }

  /**
   * Relationship writes answer 204 No Content, since JSON:API defines no 201 for them, and the spec
   * documents 204 as their only success response.
   */
  public function testRelationshipWritesDocumentNoContent(): void {
    $checked = 0;
    foreach (self::$sanitized['paths'] as $path => $operations) {
      if (!str_contains($path, '/relationships/')) {
        continue;
      }

      foreach (array_intersect_key($operations, array_flip(['post', 'patch', 'delete'])) as $method => $operation) {
        $success = array_values(array_filter(array_map('strval', array_keys($operation['responses'])), fn(string $code) => $code[0] === '2'));
        $checked++;

        $this->assertSame(['204'], $success, "$method $path");
      }
    }

    $this->assertGreaterThan(50, $checked, 'relationship writes checked');
  }

  /**
   * obj2Resource() adds the requested aggregates to every resource it renders, included ones too,
   * with that resource's own API class. So the list and the single GET of a resource declare the
   * aggregate keys of the resource and of every resource it can include, each as an "aggregate[<key>]"
   * parameter listing that key's fields, and an included resource's schema carries its aggregate fields.
   */
  public function testAggregatesAreDeclaredWhereverTheResourceIsRendered(): void {
    $container = new Container();
    $paths = self::$sanitized['paths'];
    $schemas = self::$sanitized['components']['schemas'];

    $apiByModel = [];
    $keysByApi = [];
    $namesByKey = [];
    foreach (ApiRegistry::MODEL_API_CLASSES as $apiClass) {
      $fieldsets = array_filter((new $apiClass($container))->getAggregateFieldsets());
      $apiByModel[$apiClass::getDBAclass()] = $apiClass;
      $keysByApi[$apiClass] = array_keys($fieldsets);

      foreach ($fieldsets as $key => $options) {
        $namesByKey[$key] = array_keys($options);
      }
    }

    $routesChecked = 0;
    foreach (ApiRegistry::MODEL_API_CLASSES as $apiClass) {
      $expected = $keysByApi[$apiClass];
      foreach (array_merge($apiClass::getToOneRelationships(), $apiClass::getToManyRelationships()) as $relation) {
        array_push($expected, ...($keysByApi[$apiByModel[$relation['relationType']] ?? ''] ?? []));
      }
      $expected = array_values(array_unique($expected));

      $collection = $apiClass::getBaseUri();

      foreach ([$collection, "$collection/{id}"] as $path) {
        if (!isset($paths[$path]['get'])) {
          continue;
        }

        $aggregates = [];
        foreach ($paths[$path]['get']['parameters'] as $parameter) {
          if (preg_match('/^aggregate\[(\w+)\]$/', $parameter['name'], $matches) === 1) {
            $aggregates[$matches[1]] = $parameter;
          }
        }

        $this->assertEqualsCanonicalizing($expected, array_keys($aggregates), "$path aggregate keys");

        foreach ($aggregates as $key => $parameter) {
          $this->assertSame($namesByKey[$key], $parameter['schema']['items']['enum'], "$path aggregate[$key] fields");
          $this->assertSame(['form', false], [$parameter['style'], $parameter['explode']], "$path aggregate[$key] is sent comma separated");
        }

        $routesChecked++;
      }
    }

    $this->assertGreaterThan(50, $routesChecked, 'the collection and single GET of every model API');

    $includedChecked = 0;
    foreach ($schemas as $name => $schema) {
      $items = $schema['properties']['included']['items'] ?? null;

      /* With a single includable type the builder writes its schema directly, without oneOf */
      foreach ($items === null ? [] : ($items['oneOf'] ?? [$items]) as $branch) {
        $apiClass = 'Hashtopolis\\inc\\apiv2\\model\\' . ucfirst($branch['properties']['type']['const']) . 'API';

        if (!class_exists($apiClass) || count($apiClass::getAggregateFeatures()) === 0) {
          continue;
        }

        $attributes = $branch['properties']['attributes'];

        foreach ($attributes['oneOf'] ?? [$attributes] as $shape) {
          foreach (array_keys($apiClass::getAggregateFeatures()) as $field) {
            $this->assertArrayHasKey($field, $shape['properties'], "$name included {$branch['properties']['type']['const']} lacks aggregate '$field'");
            $this->assertNotContains($field, $shape['required'] ?? [], "$name included aggregate '$field' must not be required");
          }
        }

        $includedChecked++;
      }
    }

    $this->assertGreaterThan(0, $includedChecked);
  }

  public function testNoSchemaIsNamedAfterAMissingRelation(): void {
    foreach (['raw' => self::$raw, 'sanitized' => self::$sanitized] as $variant => $spec) {
      foreach (array_keys($spec['components']['schemas']) as $name) {
        $this->assertDoesNotMatchRegularExpression(
          '/Relation(GetResponse)?$/',
          $name,
          "Schema without a relation name in $variant spec: $name"
        );
      }
    }
  }

  private function collectRefs(array $data, array &$refs): void {
    foreach ($data as $key => $value) {
      if ($key === '$ref' && is_string($value)) {
        $refs[] = $value;
      }
      else if (is_array($value)) {
        $this->collectRefs($value, $refs);
      }
    }
  }
}
