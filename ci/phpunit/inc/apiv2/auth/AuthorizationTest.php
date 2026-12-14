<?php

namespace Hashtopolis\inc\apiv2\auth;

use DI\Container;
use Hashtopolis\dba\models\AccessGroup;
use Hashtopolis\dba\models\Task;
use Hashtopolis\inc\apiv2\error\HttpForbidden;
use Hashtopolis\inc\apiv2\model\HashlistAPI;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Factory\ServerRequestFactory;

final class AuthorizationTest extends TestCase {
  public function testQuietAuthorizationPreservesIncludeDiagnostics(): void {
    $request = (new ServerRequestFactory())->createServerRequest('GET', '/api/v2/ui/hashlists')
      ->withAttribute('aud', 'api_hashtopolis')
      ->withAttribute('scope', json_encode([Task::PERM_READ => true]));
    $api = new class (new Container()) extends HashlistAPI {
      public function check(ServerRequestInterface $request, string $permission, bool $record = true): void {
        if ($record) {
          $this->authorize($request, [$permission]);
        }
        else {
          $this->authorizeStrict($request, [$permission]);
        }
      }

      public function diagnostics(): array {
        return [$this->permissionErrors, $this->missing_permissions];
      }
    };

    $api->check($request, Task::PERM_READ, false);
    $this->assertSame([null, []], $api->diagnostics());

    try {
      $api->check($request, AccessGroup::PERM_READ);
      $this->fail('Expected the missing access group permission to be recorded');
    }
    catch (HttpForbidden $error) {
      $this->assertStringContainsString(AccessGroup::PERM_READ, $error->getMessage());
    }
    $diagnostics = $api->diagnostics();
    $this->assertSame([AccessGroup::PERM_READ], $diagnostics[1]);

    $api->check($request, Task::PERM_READ, false);
    $this->assertSame($diagnostics, $api->diagnostics());

    try {
      $api->check($request->withAttribute('scope', '{}'), Task::PERM_READ, false);
      $this->fail('Expected the missing task permission to be denied');
    }
    catch (HttpForbidden $error) {
      $this->assertStringContainsString(Task::PERM_READ, $error->getMessage());
    }
    $this->assertSame($diagnostics, $api->diagnostics());
  }
}
