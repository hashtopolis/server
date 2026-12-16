<?php

namespace Hashtopolis\inc\apiv2\openapi;

use Hashtopolis\inc\apiv2\common\AbstractBaseAPI;
use Hashtopolis\inc\apiv2\common\AbstractModelAPI;
use Middlewares\Utils\HttpErrorException;
use Psr\Container\ContainerInterface;
use ReflectionClass;

/**
 * Builds the path and component entries for a model API route by
 * introspecting the API class and its DBA model features (attributes,
 * relationships, expandables, permissions).
 *
 * Where the features do not describe what a response carries, the SpecOverrides
 * handed in correct the attribute schemas per model.
 */
class ModelApiPathBuilder {
  public function __construct(
    private FeatureTypeMapper $typeMapper,
    private JsonApiFragments $jsonApiFragments,
    private SpecOverrides $overrides = new SpecOverrides()
  ) {
  }

  /**
   * @throws HttpErrorException
   */
  public function addRoute(RouteTarget $target, AbstractModelAPI $api, ContainerInterface $container, array &$paths, array &$components, array &$all_scopes): void {
    /* The spec is keyed by the path template, while the placeholder
       constraints of the raw pattern still say what kind of route this is */
    $path = $target->pathTemplate;
    $pattern = $target->pattern;
    $method = $target->httpMethod;
    $class = $api;

    /* Quick to find out if single parameter object is used */
    $singleObject = ((strstr($pattern, '/{id:')) !== false);
    $isCount = str_ends_with($path, '/count');
    $api_name_parts = explode('\\', get_class($class));
    $name = substr(end($api_name_parts), 0, -3); // Remove "API" suffix
    $typeName = lcfirst($name);
    $uri = $class->getBaseUri();

    $isRelation = (strstr($path, "/relationships/")) !== false;
    $relationTypeName = null;
    if (str_contains($pattern, "relation:")) {
      $relation = rtrim(explode("relation:", $pattern)[1], "}");
      $isToMany = array_key_exists($relation, $class::getToManyRelationships());
      $isToOne = array_key_exists($relation, $class::getToOneRelationships());
      assert(!($isToMany && $isToOne), "An relationship cant be a to one and to many at the same time.");
      $relationConfig = $isToMany
        ? $class::getToManyRelationships()[$relation]
        : $class::getToOneRelationships()[$relation];
      $isReadonly = $relationConfig['readonly'] ?? false;
      /* The resource identifiers of a relationship carry the type of the
         related resource, which is derived from its API class (see
         AbstractBaseAPI::getObjectTypeName), not the name of the
         relationship. */
      $relationApiClassName = $container->get('classMapper')->get($relationConfig['relationType']);
      $relationNameParts = explode('\\', $relationApiClassName);
      $relationTypeName = lcfirst(substr(end($relationNameParts), 0, -3));
    }
    else {
      $isToMany = $isToOne = false;
      $relation = null;
      $relationApiClassName = null;
      $isReadonly = false;
    }

    /* The runtime rejects every mutation of a readonly relationship (see
       patchToOneRelationshipLink(), updateToManyRelationship(),
       postToManyRelationshipLink() and deleteToManyRelationshipLink()), so
       the spec does not advertise the mutation operations. */
    if ($isReadonly && in_array($method, ["patch", "post", "delete"], true)) {
      return;
    }

    /* A to-one relationship is changed by writing its key on this model, with
       the checks of isAllowedToMutate() (see patchToOneRelationshipLink()). A
       key that is not a mutable column of the model makes the route answer 400
       or 403 for every request (a key that is only a form field counts as
       read-only), so the spec does not advertise it, and a key that is
       nullable lets the request clear the relationship with null. */
    $toOneKeyFeature = $isToOne
      ? (call_user_func($class::getDBAclass() . '::getFeatures')[$relationConfig['relationKey']] ?? null)
      : null;
    $isToOneWritable = $toOneKeyFeature !== null
      && !$toOneKeyFeature['read_only']
      && !$toOneKeyFeature['protected']
      && !$toOneKeyFeature['private'];

    if ($isToOne && $method === "patch" && !$isToOneWritable) {
      return;
    }

    $expandables = implode(",", $class->getExpandables());
    /**
     * Create component objects
     */
    if (!array_key_exists($name, $components)) {
      $responseFeatures = array_filter($class->getFeaturesWithoutFormfields(), fn($f) => !$f['private']);
      $responseAttributeProperties = $this->typeMapper->makeProperties($responseFeatures, true);
      $aggregateFeatures = $class->getAggregateFeatures();
      $aggregateAttributeProperties = $this->typeMapper->makeProperties($aggregateFeatures, true);
      $allResponseProperties = array_merge($responseAttributeProperties, $aggregateAttributeProperties);
      $attributesOverride = $class->getOpenAPIAttributesSchemaOverride();
      if ($attributesOverride !== null) {
        /**
         * A class that states its whole attributes schema leaves nothing for
         * the per-attribute corrections to apply to, so configuring both would
         * silently drop them.
         */
        if ($this->overrides->has($name)) {
          throw new HttpErrorException(
            "'$name' has both spec overrides and a getOpenAPIAttributesSchemaOverride(); state the corrections in the class override"
          );
        }
        $attributesSchema = $this->addAggregateProperties($attributesOverride, $aggregateAttributeProperties);
      }
      else {
        $attributesSchema = $this->overrides->apply($name, [
          "type" => "object",
          "required" => array_values(array_map(
            fn($f) => $f['alias'],
            array_filter($responseFeatures, fn($f) => !$f['pk'])
          )),
          "properties" => $allResponseProperties
        ]);
      }
      /**
       * The resource object as AbstractBaseAPI::obj2Resource builds it: the
       * primary key becomes the id, the remaining features the attributes, and
       * both the self link and the relationships are part of the resource
       * object itself rather than of the document around it.
       */
      $resourceObjectRequired = ["id", "type", "attributes", "links"];
      $resourceObjectProperties = [
        "id" => $this->jsonApiFragments->resourceIdSchema(),
        "type" => [
          "type" => "string",
          "const" => $typeName
        ],
        "attributes" => $attributesSchema,
        "links" => [
          "type" => "object",
          "required" => ["self"],
          "properties" => [
            "self" => [
              "type" => "string",
              "default" => $uri . "/1"
            ]
          ]
        ]
      ];

      $relationshipProperties = $this->makeRelationships($class, $uri, $container);
      if (count($relationshipProperties) > 0) {
        $resourceObjectRequired[] = "relationships";
        $resourceObjectProperties["relationships"] = [
          "type" => "object",
          "required" => array_keys($relationshipProperties),
          "properties" => $relationshipProperties
        ];
      }

      $resourceObject = [
        "type" => "object",
        "required" => $resourceObjectRequired,
        "properties" => $resourceObjectProperties
      ];

      /**
       * Registered as its own component so the helper routes can describe the
       * resource objects they answer with (HelperApiPathBuilder): the same
       * shape as on the model routes, inside a slimmer document.
       */
      $components[$name . "ResourceObject"] = $resourceObject;

      $expandables = $this->makeExpandables($class, $container);
      /**
       * A model without relationships has nothing to include, so it must not
       * carry an "included" member: an empty oneOf is not a valid schema.
       */
      $included = [];
      if (count($expandables) > 0) {
        $includedItems = count($expandables) === 1
          ? array_merge(["type" => "object"], $expandables[0])
          : [
              "oneOf" => array_map(
                fn($e) => array_merge(["type" => "object"], $e),
                $expandables
              ),
              "discriminator" => ["propertyName" => "type"]
            ];
        $included = ["included" => [
          "type" => "array",
          "items" => $includedItems,
        ]
        ];
      }

      $json_api_header = $this->jsonApiFragments->makeJsonApiHeader();

      /**
       * A single resource document carries only the self link, a collection
       * document the full set of cursor pagination links plus the element count
       * (see AbstractBaseAPI::getOneResource and AbstractModelAPI::get).
       */
      $properties_get_single = array_merge(
        $json_api_header,
        $this->jsonApiFragments->makeSelfLink($uri),
        ["data" => $resourceObject],
        $included
      );
      $properties_get_list = array_merge(
        $json_api_header,
        $this->jsonApiFragments->makeLinks($uri),
        $this->jsonApiFragments->makeListMeta(),
        ["data" => [
          "type" => "array",
          "items" => $resourceObject
          ]
          ],
        $included
      );

      /* The same features and rule AbstractModelAPI::post() validates a create with */
      $createFeatures = $class->getAllPostParameters($class->getCreateValidFeatures());
      $validCreateKeys = AbstractBaseAPI::validParameterKeys($createFeatures);

      /* The create properties, with the value post() fills in for an attribute a create leaves out */
      $createProperties = $this->typeMapper->makeProperties(array_intersect_key($createFeatures, array_flip($validCreateKeys)));
      foreach ($class::getCreateDefaults() as $alias => $default) {
        if (array_key_exists($alias, $createProperties)) {
          $createProperties[$alias]["default"] = $default;
        }
      }

      $properties_create = $this->jsonApiFragments->buildPatchPost(
        $createProperties,
        $typeName,
        false,
        $class::requiredCreateKeys($createFeatures)
      );
      /* Descriptions document the creation, the response corrections do not
         apply to a request schema */
      $properties_create["data"]["properties"]["attributes"] = $this->overrides->applyDescriptions(
        $name,
        $properties_create["data"]["properties"]["attributes"]
      );
      $properties_patch = $this->jsonApiFragments->buildPatchPost($this->typeMapper->makeProperties($class->getPatchValidFeatures(), true), $typeName, true);

      $components[$name . "Create"] =
        [
          "type" => "object",
          "required" => ["data"],
          "properties" => $properties_create,
        ];

      $components[$name . "Patch"] =
        [
          "type" => "object",
          "required" => ["data"],
          "properties" => $properties_patch,
        ];

      $components[$name . "PatchMultiple"] =
        [
          "type" => "object",
          "required" => ["data"],
          "properties" => $this->jsonApiFragments->buildMultipleWriteEnvelope(
            $typeName,
            $this->typeMapper->makeProperties($class->getPatchValidFeatures(), true)
          ),
        ];

      $components[$name . "DeleteMultiple"] =
        [
          "type" => "object",
          "required" => ["data"],
          "properties" => $this->jsonApiFragments->buildMultipleWriteEnvelope($typeName),
        ];

      /**
       * Reading one object, creating one and updating one all answer with the
       * same single resource document (AbstractBaseAPI::getOneResource), so all
       * three schemas share one shape.
       */
      $singleDocument = [
        "type" => "object",
        "required" => ["jsonapi", "links", "data"],
        "properties" => $properties_get_single
      ];

      $components[$name . "Response"] = $singleDocument;

      $this->addRelationComponents(
        $name,
        $relation,
        ($isToMany && !$isToOne),
        $relationTypeName,
        $isToOneWritable && $toOneKeyFeature['null'],
        $components
      );

      $components[$name . "SingleResponse"] = $singleDocument;

      $components[$name . "PostPatchResponse"] = $singleDocument;

      $components[$name . "ListResponse"] =
        [
          "type" => "object",
          "required" => ["jsonapi", "links", "meta", "data"],
          "properties" => $properties_get_list,
        ];

      $components[$name . "CountResponse"] = $this->jsonApiFragments->buildCountResponse();
    }

    /**
     * Create path objects
     */

    /* Determine the scopes required for the call */
    $required_scopes = $class->getRequiredPermissions($method);
    array_push($all_scopes, ...$required_scopes);

    $paths[$path][$method] = [
      "tags" => [
        $name . 's'
      ],
      "responses" => $this->jsonApiFragments->commonErrorResponses(),
      "security" => [
        [
          "bearerAuth" => [
            $required_scopes
          ]
        ]
      ]
    ];

    $paths[$path][$method]["description"] = $this->jsonApiFragments->makeDescription($isRelation, $method, $singleObject);

    if ($isToOne && $method === "patch" && $toOneKeyFeature['null']) {
      $paths[$path][$method]["description"] .= " Send data: null to clear it.";
    }

    if ($isRelation && in_array($method, ["post", "patch", "delete"], true)) {
      $paths[$path][$method]["responses"]["204"] =
        [
          "description" => "Successfull operation"
        ];
    }
    if ($singleObject) {
      /* Single objects could not exists */
      $paths[$path][$method]["responses"]["404"] = $this->jsonApiFragments->problemResponse("Not Found");

      /* Method specific responses and requests for single objects */
      if ($method == 'get') {
        if ($isRelation) {
          /* The relationship route answers with the linkage, the resource
             identifiers of the related resources (getToOneRelationshipLink,
             getToManyRelationshipLink) */
          $paths[$path][$method]["responses"]["200"] = $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . $name . "Relation" . ucfirst($relation) . "GetResponse"
          );
        }
        else if (str_contains($pattern, "relation:")) {
          /* The related-resource route answers with the documents of the
             related API class itself, a single resource or a paginated list
             (getToOneRelatedResource, getToManyRelatedResource) */
          $paths[$path][$method]["responses"]["200"] = $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . ucfirst($relationTypeName) . ($isToMany ? "ListResponse" : "Response")
          );
        }
        else {
          $paths[$path][$method]["responses"]["200"] = $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . $name . "Response"
          );
        }

        /* Supported by client, not by browser, disabled for APIdocs */
        // /* JSON object required */
        // $paths[$path][$method]["requestBody"] = [
        //   "required" => true,
        //   "content" => [
        //     "application/json" => [
        //       "schema" => [
        //         '$ref' => "#/components/schemas/ObjectRequest"
        //       ],
        //     ],
        // ]];
      }
      else if ($method == 'patch') {
        /* A rename can collide with an existing object */
        $paths[$path][$method]["responses"]["409"] = $this->jsonApiFragments->problemResponse("Resource already exists");

        if ($isRelation) {
          $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
            "#/components/schemas/" . $name . "Relation" . ucfirst($relation)
          );
        }
        else {
          $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
            "#/components/schemas/" . $name . "Patch"
          );

          /* AbstractModelAPI::patchSingleObject also refuses a body whose id is not the one in the path */
          $paths[$path][$method]["responses"]["409"] = $this->jsonApiFragments->problemResponse(
            "Resource already exists, or data.id does not match the id in the path"
          );

          $paths[$path][$method]["responses"]["200"] = $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . $name . "PostPatchResponse"
          );
        }
      }
      else if ($method == 'delete') {
        $paths[$path][$method]["responses"]["204"] = [
          "description" => "successfully deleted",
        ];

        if ($isRelation) {
          $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
            "#/components/schemas/" . $name . "Relation" . ucfirst($relation)
          );
        }
        /* deleteOne identifies the object by its path id and reads no body */
      }
      else if ($method == 'post') {
        $paths[$path][$method]["responses"]["204"] = [
          "description" => "successfully created",
        ];
        /* Linking a relation that already exists is a conflict */
        $paths[$path][$method]["responses"]["409"] = $this->jsonApiFragments->problemResponse("Resource already exists");

        /* The resource identifiers to link are sent as data */
        $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
          "#/components/schemas/" . $name . "Relation" . ucfirst($relation)
        );
      }
      else {
        throw new HttpErrorException("Method '$method' not implemented");
      }
    }
    else {
      /* Model API entry point */
      if ($method == 'get') {
        /* The /count route reports the number of matches under meta, it returns no objects */
        $paths[$path][$method]["responses"]["200"] = $isCount
          ? $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . $name . "CountResponse"
          )
          : $this->jsonApiFragments->jsonApiResponse(
            "successful operation",
            "#/components/schemas/" . $name . "ListResponse"
          );

        /* Supported by client, not by browser, disabled for APIdocs */
        // $paths[$path][$method]["requestBody"] = [
        //   "content" => [
        //     "application/json" => [
        //       "schema" => [
        //         '$ref' => "#/components/schemas/ObjectListRequest"
        //       ],
        //     ]
        // ]];
      }
      else if ($method == 'post') {
        $paths[$path][$method]["responses"]["201"] = $this->jsonApiFragments->jsonApiResponse(
          "successful operation",
          "#/components/schemas/" . $name . "PostPatchResponse"
        );
        /* Creating an object whose unique attributes are taken is a conflict */
        $paths[$path][$method]["responses"]["409"] = $this->jsonApiFragments->problemResponse("Resource already exists");

        if ($isRelation) {
          $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
            "#/components/schemas/" . $name . "Relation" . ucfirst($relation)
          );
        }
        else {
          $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
            "#/components/schemas/" . $name . "Create"
          );
        }
      }
      else if ($method == 'patch') {
        /**
         * patchMultiple: the resource records to update are sent as data, the
         * updated objects are not returned (see AbstractModelAPI::patchMultiple).
         */
        $paths[$path][$method]["responses"]["204"] = [
          "description" => "successfully updated",
        ];
        $paths[$path][$method]["responses"]["404"] = $this->jsonApiFragments->problemResponse("Not Found");
        $paths[$path][$method]["responses"]["409"] = $this->jsonApiFragments->problemResponse("Resource already exists");
        $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
          "#/components/schemas/" . $name . "PatchMultiple"
        );
      }
      else if ($method == 'delete') {
        /**
         * deleteMultiple: the resource identifiers to delete are sent as data
         * (see AbstractModelAPI::deleteMultiple).
         */
        $paths[$path][$method]["responses"]["204"] = [
          "description" => "successfully deleted",
        ];
        $paths[$path][$method]["responses"]["404"] = $this->jsonApiFragments->problemResponse("Not Found");
        $paths[$path][$method]["requestBody"] = $this->jsonApiFragments->jsonApiRequestBody(
          "#/components/schemas/" . $name . "DeleteMultiple"
        );
      }
      else {
        throw new HttpErrorException("Method '$method' not implemented");
      }
    }

    if ($singleObject && $method == 'get') {
      $parameters = [
        [
          "name" => "id",
          "in" => "path",
          "required" => true,
          "schema" => [
            "type" => "integer",
            "format" => "int32",
            "example" => 10,
          ]
        ]
      ];

      if (!str_contains($pattern, "relation:")) {
        array_push($parameters, ...$this->makeSingleResourceParameters($class, $container));
      }
      else if (!$isRelation) {
        /**
         * /{id}/<relationship> answers with the related API class: a to-many relationship lists the
         * related resources with getManyResources(), a to-one relationship answers one of them with
         * getOneResource(). The relationship route (/relationships/) reads no query parameters, it
         * doesn't paginate yet.
         */
        assert($relationApiClassName !== null);
        $relatedApi = new $relationApiClassName($container);
        $relatedParameters = $isToMany
          ? $this->makeListParameters($relatedApi, $container)
          : $this->makeSingleResourceParameters($relatedApi, $container);
        array_push($parameters, ...$relatedParameters);
      }
    }
    else {
      if ($method == 'get') {
        /**
         * The /count route counts the objects matching the filters, so it takes
         * the filters but neither pagination nor include (AbstractModelAPI::count).
         */
        if ($isCount) {
          $paths[$path][$method]["parameters"] = [
            $this->makeFilterParameter($this->primaryKeyFeature($class)),
            [
              "name" => "include_total",
              "in" => "query",
              "schema" => [
                "type" => "boolean"
              ],
              "example" => true,
              "description" => "Also report the number of accessible objects without any filter applied, as `meta.total_count`"
            ]
          ];
          return;
        }
        $parameters = $this->makeListParameters($class, $container);
      }
      else {
        $parameters = [];
      }
    }
    $paths[$path][$method]["parameters"] = $parameters;
  }

  /**
   * Add the aggregate properties to an attributes schema supplied by
   * getOpenAPIAttributesSchemaOverride(). The override replaces the
   * feature-derived attributes, but aggregateData() still appends its fields to
   * whatever the override describes, so they have to be part of it.
   *
   * An override that offers a choice of shapes carries the aggregates in every
   * branch, since any of them can be returned with an aggregate requested.
   *
   * @param array<string, mixed> $schema
   * @param array<string, mixed> $aggregateProperties
   * @return array<string, mixed>
   */
  private function addAggregateProperties(array $schema, array $aggregateProperties): array {
    if (count($aggregateProperties) === 0) {
      return $schema;
    }
    if (array_key_exists("oneOf", $schema)) {
      $schema["oneOf"] = array_map(
        fn(array $branch) => $this->addAggregateProperties($branch, $aggregateProperties),
        $schema["oneOf"]
      );
      return $schema;
    }
    /* Aggregates are only produced on request, so they are never required */
    $schema["properties"] = array_merge($schema["properties"] ?? [], $aggregateProperties);
    return $schema;
  }

  /**
   * The "filter" query parameter, a deep object whose keys are attribute names
   * optionally suffixed with a comparison operator.
   */
  private function makeFilterParameter(?array $primaryKey): array {
    $exampleKey = ($primaryKey['alias'] ?? "id") . "__gt";
    return [
      "name" => "filter",
      "in" => "query",
      "style" => "deepObject",
      "explode" => true,
      "schema" => [
        "type" => "object",
        "additionalProperties" => [
          "type" => "string"
        ]
      ],
      "description" => "Filters results using a query. Every key is an attribute name optionally suffixed with a comparison operator, e.g. `filter[" . $exampleKey . "]=200`.",
      "example" => [$exampleKey => "200"]
    ];
  }

  /**
   * The primary key feature of an API class's model, for filter and cursor examples.
   */
  private function primaryKeyFeature($class): ?array {
    return array_find(call_user_func($class->getDBAclass() . '::getFeatures'), fn(array $feature) => $feature["pk"] === true);
  }

  /**
   * The query parameters of a paginated list of $class's resources. AbstractModelAPI::getManyResources()
   * reads them, and it serves both the collection route and the to-many related-resource routes
   * (/{id}/<relationship>) that list the related resources, so both declare them.
   */
  private function makeListParameters($class, ContainerInterface $container): array {
    $primaryKey = $this->primaryKeyFeature($class);
    $exampleCursor = "{\"primary\":{\"" . ($primaryKey['alias'] ?? "id") . "\": 123}}";
    $parameters = [
      [
        "name" => "page[after]",
        "in" => "query",
        "required" => false,
        "schema" => [
          "type" => "string",
          "pattern" => "^[A-Za-z0-9+/]*={0,2}$",
        ],
        "description" => "Pointer to paginate to retrieve the data after the object provided. Specify the `base64` encoded JSON string in a **uniquely identifiable** manner (e.g. object IDs), i.e. by using one (primary) or two (primary and secondary) fields that allow for **stable** sorting.
            \n\nFormat: `{\"primary\":{\"someField\": 123},\"secondary\":{\"someOtherOptionalField\": \"Foo\"}}`
            \n\nExample: `$exampleCursor` -> `" . (base64_encode($exampleCursor)) . "`"
      ],
      [
        "name" => "page[before]",
        "in" => "query",
        "required" => false,
        "schema" => [
          "type" => "string",
          "pattern" => "^[A-Za-z0-9+/]*={0,2}$",
        ],
        "description" => "Pointer to paginate to retrieve the data before the object provided. Specify the `base64` encoded JSON string in a **uniquely identifiable** manner (e.g. object IDs), i.e. by using one (primary) or two (primary and secondary) fields that allow for **stable** sorting.
            \n\nFormat: `{\"primary\":{\"someField\": 123},\"secondary\":{\"someOtherOptionalField\": \"Foo\"}}`
            \n\nExample: `$exampleCursor` -> `" . (base64_encode($exampleCursor)) . "`"
      ],
      [
        "name" => "page[size]",
        "in" => "query",
        "required" => false,
        "schema" => [
          "type" => "integer",
          "format" => "int32",
          "minimum" => 1
        ],
        "description" => "Amount of data to retrieve inside a single page"
      ],
      $this->makeFilterParameter($primaryKey),
      $this->makeSortParameter(),
      $this->makeIncludeParameter($class)
    ];
    array_push($parameters, ...$this->makeAggregateParameters($this->aggregateFieldsets($class, $container)));

    return $parameters;
  }

  /**
   * The query parameters of a single resource of $class, which getOneResource() reads: include,
   * and aggregate when the resource or one it can include has aggregates.
   */
  private function makeSingleResourceParameters($class, ContainerInterface $container): array {
    return [
      $this->makeIncludeParameter($class),
      ...$this->makeAggregateParameters($this->aggregateFieldsets($class, $container))
    ];
  }

  /**
   * The aggregate fieldsets a response about $class can contain: its own and those of the resources it
   * can include. obj2Resource() computes the aggregates of every resource it renders with that
   * resource's own API class, so an included resource's fieldset applies as well.
   *
   * @return array<string, array{type: string, names: string[]}> fieldset key => the JSON:API type it
   *   applies to and its aggregate names
   */
  private function aggregateFieldsets($class, ContainerInterface $container): array {
    $classMapper = $container->get('classMapper');

    $classes = [$class];
    foreach (array_merge($class->getToOneRelationships(), $class->getToManyRelationships()) as $relation) {
      /* Every API class is registered at runtime; a spec built for a subset of them (the fixture tests) skips the others */
      if ($classMapper->has($relation['relationType'])) {
        $classes[] = new ($classMapper->get($relation['relationType']))($container);
      }
    }

    $fieldsets = [];
    foreach ($classes as $api) {
      /* The JSON:API type, as the response schemas name it: the API class without "API" */
      $type = lcfirst(substr((new ReflectionClass($api))->getShortName(), 0, -3));

      foreach ($api->getAggregateFieldsets() as $key => $options) {
        if (!empty($options)) {
          $fieldsets[$key] = ['type' => $type, 'names' => array_keys($options)];
        }
      }
    }

    return $fieldsets;
  }

  /**
   * One "aggregate[<key>]" query parameter per fieldset key, listing the aggregate names the key
   * allows. aggregateData() splits the value on commas, which "style: form, explode: false"
   * serializes from a string array, and refuses an unknown name with 400; a key that matches no
   * rendered resource is ignored. A single deepObject "aggregate" parameter can't say this:
   * OpenAPI leaves arrays inside a deepObject undefined.
   *
   * @param array<string, array{type: string, names: string[]}> $fieldsets see aggregateFieldsets()
   */
  private function makeAggregateParameters(array $fieldsets): array {
    $parameters = [];
    foreach ($fieldsets as $key => $fieldset) {
      $parameters[] = [
        "name" => "aggregate[$key]",
        "in" => "query",
        "required" => false,
        "style" => "form",
        "explode" => false,
        "schema" => [
          "type" => "array",
          "items" => [
            "type" => "string",
            "enum" => $fieldset['names']
          ]
        ],
        "description" => "Computed fields to add to every `{$fieldset['type']}` in the response, included ones as well.",
        "example" => $fieldset['names']
      ];
    }

    return $parameters;
  }

  /**
   * The "sort" query parameter. AbstractBaseAPI::makeOrderFilterTemplates() reads it as a
   * comma separated list, which "style: form, explode: false" serializes from a string array.
   * The keys are not enumerated: besides the attributes they include "-" prefixes and
   * relationship fields, which would multiply the list for every endpoint.
   */
  private function makeSortParameter(): array {
    return [
      "name" => "sort",
      "in" => "query",
      "required" => false,
      "style" => "form",
      "explode" => false,
      "schema" => [
        "type" => "array",
        "items" => [
          "type" => "string"
        ]
      ],
      "description" => "Attributes to sort by, comma separated and applied in order. Prefix an attribute with `-` to sort it descending. "
        . "`id` stands for the primary key, and a related resource's attribute can be given as `<relationship>.<attribute>` (one level). "
        . "Without the primary key in the list, it is added as the last sort key, so equal values keep a stable order.",
      "example" => ["-id"]
    ];
  }

  /**
   * The JSON:API "include" query parameter. The API reads it as a single comma
   * separated value, which is exactly how "style: form, explode: false"
   * serializes a string array: `?include=a,b`.
   */
  private function makeIncludeParameter($class): array {
    $expandables = $class->getExpandables();
    $parameter = [
      "name" => "include",
      "in" => "query",
      "style" => "form",
      "explode" => false,
      "schema" => [
        "type" => "array",
        "items" => [
          "type" => "string"
        ]
      ],
      "description" => "Relationships to include in the response, comma seperated. Possible options: " . implode(", ", $expandables)
    ];
    if (count($expandables) > 0) {
      $parameter["schema"]["items"]["enum"] = array_values($expandables);
      $parameter["example"] = array_slice(array_values($expandables), 0, 2);
    }
    return $parameter;
  }

  /**
   * Relation schemas only exist for relationship routes. Other routes of the
   * same model carry no relation name, so nothing must be emitted for them:
   * that produced a nameless "<Model>Relation" schema with a null type const.
   *
   * The resource identifiers inside carry $relationTypeName, the resource
   * type of the related API class, matching the identifiers the runtime
   * emits and accepts.
   *
   * The GetResponse is the linkage the relationship route answers with. An
   * unset to-one relationship is answered with null data, like the linkage
   * inside the resource object (see makeRelationships). A to-one request
   * may send null data as well when $isNullable, to clear the relationship.
   */
  private function addRelationComponents(string $name, ?string $relation, bool $isToMany, ?string $relationTypeName, bool $isNullable, array &$components): void {
    if ($relation === null) {
      return;
    }
    assert($relationTypeName !== null);
    $properties = $this->jsonApiFragments->buildPostPatchRelation($relationTypeName, $isToMany);

    /* A to-one linkage can be null when it is read, and when it is written where the key is nullable */
    $nullableProperties = $isToMany ? null : ["data" => ["oneOf" => [$properties["data"], ["type" => "null"]]]];

    $components[$name . "Relation" . ucfirst($relation)] =
      [
        "type" => "object",
        "required" => ["data"],
        "properties" => (!$isToMany && $isNullable) ? $nullableProperties : $properties,
      ];

    $getProperties = $isToMany ? $properties : $nullableProperties;
    $components[$name . "Relation" . ucfirst($relation) . "GetResponse"] =
      [
        "type" => "object",
        "required" => ["data"],
        "properties" => $getProperties
      ];
  }

  private function makeRelationships($class, $uri, $container = null): array {
    $toOneRelationships = $class->getToOneRelationships();
    $toManyRelationships = $class->getToManyRelationships();

    // Legacy behavior when no container is provided
    if ($container === null) {
      $properties = [];
      $relationshipsNames = array_merge(array_keys($toOneRelationships), array_keys($toManyRelationships));
      sort($relationshipsNames);
      foreach ($relationshipsNames as $relationshipName) {
        $self = $uri . "/relationships/" . $relationshipName;
        $related = $uri . "/" . $relationshipName;
        $properties[] = [
          "properties" => [
            $relationshipName => [
              "type" => "object",
              "properties" => [
                "links" => [
                  "type" => "object",
                  "properties" => [
                    "self" => [
                      "type" => "string",
                      "default" => $self
                    ],
                    "related" => [
                      "type" => "string",
                      "default" => $related
                    ]
                  ]
                ]
              ]
            ]
          ]
        ];
      }
      return $properties;
    }

    // New behavior with container: resolve relationship types
    $properties = [];
    $classMapper = $container->get('classMapper');

    $allRelationships = array_merge($toOneRelationships, $toManyRelationships);
    ksort($allRelationships);

    foreach ($allRelationships as $relationshipName => $relationshipConfig) {
      $self = $uri . "/relationships/" . $relationshipName;
      $related = $uri . "/" . $relationshipName;
      $isToMany = array_key_exists($relationshipName, $toManyRelationships);

      $relationType = $relationshipConfig['relationType'];
      $apiClassName = $classMapper->get($relationType);
      $nameParts = explode('\\', $apiClassName);
      $typeName = lcfirst(substr(end($nameParts), 0, -3));

      $resourceIdentifier = [
        "type" => "object",
        "required" => ["type", "id"],
        "properties" => [
          "type" => [
            "type" => "string",
            "const" => $typeName
          ],
          "id" => $this->jsonApiFragments->resourceIdSchema()
        ]
      ];

      $dataSchema = $isToMany
        ? ["type" => "array", "items" => $resourceIdentifier]
        : ["oneOf" => [$resourceIdentifier, ["type" => "null"]]];

      $properties[$relationshipName] = [
        "type" => "object",
        "required" => ["links"],
        "properties" => [
          "links" => [
            "type" => "object",
            "required" => ["self", "related"],
            "properties" => [
              "self" => [
                "type" => "string",
                "default" => $self
              ],
              "related" => [
                "type" => "string",
                "default" => $related
              ]
            ]
          ],
          "data" => $dataSchema
        ]
      ];
    }
    return $properties;
  }

  //TODO expandables array is unnecessarily indexed in the swagger UI
  private function makeExpandables($class, $container): array {
    $properties = [];
    $expandables = array_merge($class->getToOneRelationships(), $class->getToManyRelationships());
    foreach ($expandables as $expand => $expandVal) {
      $expandClass = $expandVal["relationType"];
      $expandApiClass = new ($container->get('classMapper')->get($expandClass))($container);
      $nameParts = explode('\\', get_class($expandApiClass));
      $modelName = substr(end($nameParts), 0, -3);
      $typeName = lcfirst($modelName);
      $features = array_filter($expandApiClass->getFeaturesWithoutFormfields(), fn($f) => !$f['private']);
      $attrProperties = $this->typeMapper->makeProperties($features, true);
      $requiredAttributes = array_values(array_map(
        fn($f) => $f['alias'],
        array_filter($features, fn($f) => !$f['pk'])
      ));
      /* An included resource is built by the same obj2Resource, so the
         corrections of its model apply to it as well */
      $attributesSchema = $this->overrides->apply($modelName, [
        "type" => "object",
        "required" => $requiredAttributes,
        "properties" => $attrProperties
      ]);
      /* obj2Resource() computes an included resource's aggregates with its own API class as well */
      $attributesSchema = $this->addAggregateProperties(
        $attributesSchema,
        $this->typeMapper->makeProperties($expandApiClass->getAggregateFeatures(), true)
      );
      $properties[$typeName] = [
        "required" => ["id", "type", "attributes"],
        "properties" => [
          "id" => $this->jsonApiFragments->resourceIdSchema(),
          "type" => [
            "type" => "string",
            "const" => $typeName
          ],
          "attributes" => $attributesSchema
        ]
      ];
    };
    return array_values($properties);
  }
}
