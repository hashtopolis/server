<?php

namespace Hashtopolis\inc\apiv2;

use DI\Container;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\HashlistHashlist;
use Hashtopolis\dba\models\Task;
use Hashtopolis\inc\apiv2\auth\RequestIdentity;
use Hashtopolis\inc\apiv2\model\HashlistAPI;
use Hashtopolis\inc\defines\DTaskTypes;
use Hashtopolis\TestBase;
use ReflectionMethod;
use Slim\Psr7\Factory\ServerRequestFactory;

require_once __DIR__ . '/../../TestBase.php';

final class HashlistAggregatesTest extends TestBase {
  public function testCountsVisibleParentTasksOnceAndExcludesHiddenParents(): void {
    $fixture = $this->createTaskHelper();
    $member = $fixture['hashlist'];
    $visibleGroup = $fixture['accessGroup'];
    $hiddenGroup = $this->createAccessGroup('hidden_parent');
    $visibleParent = $this->createHashlist($visibleGroup, $fixture['hashType']);
    $hiddenParent = $this->createHashlist($hiddenGroup, $fixture['hashType']);
    $empty = $this->createHashlist($visibleGroup, $fixture['hashType']);
    $visibleWrapper = $this->createTaskWrapper($visibleGroup, $visibleParent, DTaskTypes::SUPERTASK);
    $hiddenWrapper = $this->createTaskWrapper($hiddenGroup, $hiddenParent);
    $this->createTask($visibleWrapper, $fixture['crackerBinary'], $fixture['crackerBinaryType']);
    $this->createTask($visibleWrapper, $fixture['crackerBinary'], $fixture['crackerBinaryType']);
    $this->createTask($hiddenWrapper, $fixture['crackerBinary'], $fixture['crackerBinaryType']);

    // The schema also permits duplicate and self-referencing memberships.
    foreach ([$visibleParent, $visibleParent, $hiddenParent, $member] as $parent) {
      $this->createDatabaseObject(
        Factory::getHashlistHashlistFactory(),
        new HashlistHashlist(null, $parent->getId(), $member->getId()),
      );
    }

    $fieldsets = ['hashlist' => 'taskCount'];
    $request = (new ServerRequestFactory())->createServerRequest('GET', '/api/v2/ui/hashlists')
      ->withQueryParams(['aggregate' => $fieldsets])
      ->withAttribute('aud', 'api_hashtopolis')
      ->withAttribute('scope', json_encode([Task::PERM_READ => true]));
    $api = new HashlistAPI(new Container());
    $user = $fixture['user'];
    $api->setIdentity(new RequestIdentity(
      $user->getId(),
      (string)$user->getUsername(),
      (int)$user->getRightGroupId(),
      json_encode([Task::PERM_READ => true]),
      'api_hashtopolis',
      $user,
    ));
    (new ReflectionMethod($api, 'prepareAggregates'))->invoke($api, [$member, $visibleParent, $hiddenParent, $empty], $request);

    $included = [];
    $this->assertSame(['taskCount' => 3], $api->aggregateData($member, $included, $fieldsets));
    $this->assertSame(['taskCount' => 2], $api->aggregateData($visibleParent, $included, $fieldsets));
    $this->assertSame(['taskCount' => 0], $api->aggregateData($empty, $included, $fieldsets));
    $this->assertSame([], $api->aggregateData($hiddenParent, $included, $fieldsets));
  }
}
