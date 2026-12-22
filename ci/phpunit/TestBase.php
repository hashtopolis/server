<?php

namespace Hashtopolis;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\AbstractModelFactory;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\ApiGroup;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\dba\models\AccessGroup;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\dba\models\Agent;
use Hashtopolis\dba\models\Chunk;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\CrackerBinaryHashtype;
use Hashtopolis\dba\models\File;
use Hashtopolis\dba\models\FileDownload;
use Hashtopolis\dba\models\FileTask;
use Hashtopolis\dba\models\Hashlist;
use Hashtopolis\dba\models\HashType;
use Hashtopolis\dba\models\HealthCheck;
use Hashtopolis\dba\models\HealthCheckAgent;
use Hashtopolis\dba\models\JwtApiKey;
use Hashtopolis\dba\models\RightGroup;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\models\TaskWrapper;
use Hashtopolis\dba\models\User;
use Hashtopolis\dba\models\UserFactory;
use Hashtopolis\inc\apiv2\error\HttpConflict;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\apiv2\error\InternalError;
use Hashtopolis\inc\defines\DHealthCheckAgentStatus;
use Hashtopolis\inc\defines\DHealthCheckMode;
use Hashtopolis\inc\defines\DHealthCheckStatus;
use Hashtopolis\inc\defines\DHealthCheckType;
use Hashtopolis\inc\defines\DFileDownloadStatus;
use Hashtopolis\inc\defines\DHashlistFormat;
use Hashtopolis\inc\defines\DTaskTypes;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\StartupConfig;
use Hashtopolis\inc\utils\UserUtils;
use PHPUnit\Framework\TestCase;
use Override;
use RuntimeException;

require_once(dirname(__FILE__) . '/TestMocks.php');
require_once(dirname(__FILE__) . '/../../src/inc/startup/include.php');

class TestBase extends TestCase {
  private array $databaseObjects;
  private string $savedDbType;
  /** @var array<int, array{proc: resource, docroot: string}> HTTP file servers started by serveHttpFile() */
  private array $httpFileServers = [];
  protected User $adminUser;

  #[Override]
  protected function setUp(): void {
    parent::setUp();

    $this->databaseObjects = [];
    $this->httpFileServers = [];
    $this->savedDbType = (string)getenv('HASHTOPOLIS_DB_TYPE');
    $this->adminUser = new User(1, 'admin', 'admin@example.com', 'hash', 'salt', 1, 0, 0, time(), 3600, 1);

    // Avoid test warnings
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $_SERVER['SERVER_PORT'] = $_SERVER['SERVER_PORT'] ?? 80;

    \hashtopolis_clear_test_mocks();
  }

  /**
   * @throws HTException
   */
  #[Override]
  protected function tearDown(): void {
    \hashtopolis_clear_test_mocks();

    // shut down the HTTP file servers started by serveHttpFile()
    foreach ($this->httpFileServers as $server) {
      proc_terminate($server['proc']);
      proc_close($server['proc']);
      foreach (glob($server['docroot'] . '/*') ?: [] as $path) {
        unlink($path);
      }
      rmdir($server['docroot']);
    }
    $this->httpFileServers = [];

    $numObjects = sizeof($this->databaseObjects);
    for ($i = $numObjects - 1; $i >= 0; $i--) {
      $factory = $this->databaseObjects[$i]["factory"];
      $object = $this->databaseObjects[$i]["object"];
      // we cover special complex objects here and just use utils functions for these to avoid too complex dependency problems on deletion
      if ($factory instanceof UserFactory) {
        UserUtils::deleteUser($object->getId(), $this->adminUser);
      }
      else {
        // remove the hashtype associations of cracker binaries and hashtypes before
        // deleting them, otherwise the foreign key constraints on CrackerBinaryHashtype
        // would fail
        if ($object instanceof CrackerBinary) {
          $qF = new QueryFilter(CrackerBinaryHashtype::CRACKER_BINARY_ID, $object->getId(), "=");
          Factory::getCrackerBinaryHashtypeFactory()->massDeletion([Factory::FILTER => $qF]);
        }
        else if ($object instanceof HashType) {
          $qF = new QueryFilter(CrackerBinaryHashtype::HASH_TYPE_ID, $object->getId(), "=");
          Factory::getCrackerBinaryHashtypeFactory()->massDeletion([Factory::FILTER => $qF]);
        }
        $factory->delete($object);
      }
    }

    // Restore the DB type environment variable so putenv() in one test
    // does not leak into the next test (affects LikeFilter etc.)
    if ($this->savedDbType !== '') {
      putenv('HASHTOPOLIS_DB_TYPE=' . $this->savedDbType);
    }
    else {
      putenv('HASHTOPOLIS_DB_TYPE');
    }
    StartupConfig::getInstance(true);

    parent::tearDown();
  }

  /**
   * @throws Exception
   */
  protected function createChunk(Task $task, Agent $agent, int $state): Chunk {
    $chunk = $this->createDatabaseObject(
      Factory::getChunkFactory(),
      new Chunk(null, $task->getId(), 0, 100, $agent->getId(), time(), 0, 0, 0, $state, 0, 0)
    );
    $this->assertTrue($chunk instanceof Chunk);
    return $chunk;
  }

  /**
   * @throws Exception
   */
  protected function createAccessGroup(string $prefix): AccessGroup {
    $group = $this->createDatabaseObject(
      Factory::getAccessGroupFactory(),
      new AccessGroup(null, $prefix . '_' . uniqid())
    );
    $this->assertTrue($group instanceof AccessGroup);
    return $group;
  }

  /**
   * @throws Exception
   */
  protected function createAccessGroupUser(User $user, AccessGroup $accessGroup): AccessGroupUser {
    $relation = $this->createDatabaseObject(
      Factory::getAccessGroupUserFactory(),
      new AccessGroupUser(null, $accessGroup->getId(), $user->getId())
    );
    $this->assertTrue($relation instanceof AccessGroupUser);
    return $relation;
  }

  /**
   * @throws Exception
   */
  protected function createRightGroup(): RightGroup {
    $group = $this->createDatabaseObject(
      Factory::getRightGroupFactory(),
      new RightGroup(null, 'phpunit-' . uniqid('', true), '[]')
    );
    $this->assertTrue($group instanceof RightGroup);
    return $group;
  }

  /**
   * creates an API group in the database for testing
   *
   * @param string|null $permissions permissions for the API group as a JSON string
   * @return ApiGroup instance of ApiGroup
   * @throws Exception
   */
  protected function createApiGroup(?string $permissions = '{}'): ApiGroup {
    $group = $this->createDatabaseObject(
      Factory::getApiGroupFactory(),
      new ApiGroup(null, $permissions, 'test-group-' . uniqid('', true))
    );
    $this->assertTrue($group instanceof ApiGroup);
    return $group;
  }

  /**
   * @throws InternalError
   * @throws HTException
   * @throws HttpError
   * @throws HttpConflict
   */
  protected function createUser(string $prefix): User {
    $username = $prefix . '_' . uniqid();
    $user = UserUtils::createUser($username, $username . '@example.com', $this->createRightGroup()->getId(), $this->adminUser);
    $this->registerDatabaseObject(Factory::getUserFactory(), $user);
    return $user;
  }

  /**
   * @throws Exception
   */
  protected function createHashType(): HashType {
    $hashType = $this->createDatabaseObject(
      Factory::getHashTypeFactory(),
      new HashType(null, 'hash_type_' . uniqid(), 0, 0)
    );
    $this->assertTrue($hashType instanceof HashType);
    return $hashType;
  }

  /**
   * @throws Exception
   */
  protected function createHashlist(AccessGroup $group, HashType $hashType, int $isSecret = 0, int $hexSalt = 0): Hashlist {
    $hashlist = $this->createDatabaseObject(
      Factory::getHashlistFactory(),
      new Hashlist(null, 'hashlist_' . uniqid(), DHashlistFormat::PLAIN, $hashType->getId(), 1, ':', 0, $isSecret, $hexSalt, 0, $group->getId(), '', 0, 0, 0)
    );
    $this->assertTrue($hashlist instanceof Hashlist);
    return $hashlist;
  }

  /**
   * @throws Exception
   */
  protected function createTaskWrapper(AccessGroup $group, Hashlist $hashlist, int $taskType = DTaskTypes::NORMAL): TaskWrapper {
    $taskWrapper = $this->createDatabaseObject(
      Factory::getTaskWrapperFactory(),
      new TaskWrapper(null, 1, 1, $taskType, $hashlist->getId(), $group->getId(), 'wrapper_' . uniqid(), 0, 0)
    );
    $this->assertTrue($taskWrapper instanceof TaskWrapper);
    return $taskWrapper;
  }

  /**
   * @throws Exception
   */
  protected function createCrackerBinaryType(): CrackerBinaryType {
    $crackerBinaryType = $this->createDatabaseObject(
      Factory::getCrackerBinaryTypeFactory(),
      new CrackerBinaryType(null, 'type_' . uniqid(), 1)
    );
    $this->assertTrue($crackerBinaryType instanceof CrackerBinaryType);
    return $crackerBinaryType;
  }

  /**
   * @throws Exception
   */
  protected function createCrackerBinary(CrackerBinaryType $crackerBinaryType, int $accessGroupId = 1): CrackerBinary {
    $crackerBinary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $crackerBinaryType->getId(), '1.0.' . uniqid(), 'https://example.invalid/' . uniqid(), 'binary_' . uniqid(), null, $accessGroupId)
    );
    $this->assertTrue($crackerBinary instanceof CrackerBinary);
    return $crackerBinary;
  }

  /**
   * @throws Exception
   */
  protected function createTask(TaskWrapper $taskWrapper, CrackerBinary $crackerBinary, CrackerBinaryType $crackerBinaryType, ?int $usePreprocessor = null, string $preprocessorCommand = ''): Task {
    $task = $this->createDatabaseObject(
      Factory::getTaskFactory(),
      new Task(null, 'task_' . uniqid(), '--attack-mode 0', 60, 30, 0, 0, 1, 1, '#ffffff', 0, 0, 0, 0, $crackerBinary->getId(), $crackerBinaryType->getId(), $taskWrapper->getId(), 0, '', 0, 0, 0, $usePreprocessor ?? 0, $preprocessorCommand)
    );
    $this->assertTrue($task instanceof Task);
    return $task;
  }

  /**
   * @throws Exception
   */
  protected function createJwtApiKey(User $user, ?int $startValid = null, ?int $endValid = null, int $isRevoked = 0, string $tokenName = "test-token"): JwtApiKey {
    $key = $this->createDatabaseObject(
      Factory::getJwtApiKeyFactory(),
      new JwtApiKey(null, $startValid ?? time(), $endValid ?? time() + 3600, $user->getId(), $tokenName, $isRevoked)
    );
    $this->assertTrue($key instanceof JwtApiKey);
    return $key;
  }

  /**
   * @throws Exception
   */
  protected function createHealthCheck(CrackerBinary $crackerBinary, int $status = DHealthCheckStatus::PENDING, int $checkType = DHealthCheckType::BRUTE_FORCE, int $hashtypeId = DHealthCheckMode::MD5, int $expectedCracks = 0, string $attackCmd = ''): HealthCheck {
    $check = $this->createDatabaseObject(
      Factory::getHealthCheckFactory(),
      new HealthCheck(null, time(), $status, $checkType, $hashtypeId, $crackerBinary->getId(), $expectedCracks, $attackCmd)
    );
    $this->assertTrue($check instanceof HealthCheck);
    return $check;
  }

  /**
   * @throws Exception
   */
  protected function createHealthCheckAgent(HealthCheck $healthCheck, Agent $agent, int $status = DHealthCheckAgentStatus::PENDING, int $cracked = 0, int $numGpus = 0, int $start = 0, int $end = 0, string $errors = ''): HealthCheckAgent {
    $agentCheck = $this->createDatabaseObject(
      Factory::getHealthCheckAgentFactory(),
      new HealthCheckAgent(null, $healthCheck->getId(), $agent->getId(), $status, $cracked, $numGpus, $start, $end, $errors)
    );
    $this->assertTrue($agentCheck instanceof HealthCheckAgent);
    return $agentCheck;
  }

  /**
   * @throws Exception
   */
  protected function createFile(AccessGroup $group, int $isSecret = 0, ?string $filename = null, int $size = 0, int $fileType = 0, int $lineCount = 0): File {
    $file = $this->createDatabaseObject(
      Factory::getFileFactory(),
      new File(null, $filename ?? 'file_' . uniqid(), $size, $isSecret, $fileType, $group->getId(), $lineCount, null)
    );
    $this->assertTrue($file instanceof File);
    return $file;
  }

  /**
   * @throws Exception
   */
  protected function createFileTask(File $file, Task $task): FileTask {
    $fileTask = $this->createDatabaseObject(
      Factory::getFileTaskFactory(),
      new FileTask(null, $file->getId(), $task->getId())
    );
    $this->assertTrue($fileTask instanceof FileTask);
    return $fileTask;
  }

  /**
   * @throws Exception
   */
  protected function createFileDownload(int $fileId, int $status = DFileDownloadStatus::PENDING): FileDownload {
    $fileDownload = $this->createDatabaseObject(
      Factory::getFileDownloadFactory(),
      new FileDownload(null, time(), $fileId, $status)
    );
    $this->assertTrue($fileDownload instanceof FileDownload);
    return $fileDownload;
  }

  /**
   * @throws Exception
   */
  protected function createAgent(string $prefix, int $isTrusted = 1): Agent {
    $suffix = uniqid();
    $agent = $this->createDatabaseObject(
      Factory::getAgentFactory(),
      new Agent(null, $prefix . '_' . $suffix, 'uid_' . $suffix, 0, '[]', '', 0, 1, $isTrusted, 'token_' . $suffix, 'idle', time(), '127.0.0.1', null, 0, 'sig_' . $suffix)
    );
    $this->assertTrue($agent instanceof Agent);
    return $agent;
  }

  /**
   * used to create a task wrapper and its associated dependencies for testing
   *
   * @param bool $createAccessGroupUser adding access group user association if true. Otherwise not.
   * @param int $taskTypeForTaskWrapper task type for task wrapper
   * @return array
   */
  public function createTaskWrapperHelper(bool $createAccessGroupUser = true, int $taskTypeForTaskWrapper = DTaskTypes::NORMAL): array {
    $user = $this->createUser("phpunit");
    $accessGroup = $this->createAccessGroup("phpunit");
    if ($createAccessGroupUser) {
      $this->createAccessGroupUser($user, $accessGroup);
    }

    $hashType = $this->createHashType();
    $hashList = $this->createHashlist($accessGroup, $hashType);

    $taskWrapper = $this->createTaskWrapper($accessGroup, $hashList, $taskTypeForTaskWrapper);

    return ["user" => $user, "accessGroup" => $accessGroup, "hashType" => $hashType, "hashlist" => $hashList, "taskWrapper" => $taskWrapper];
  }

  /**
   * used to create a task and its associated dependencies for testing
   *
   * @return array
   */
  public function createTaskHelper(): array {
    $taskWrapperHelper = $this->createTaskWrapperHelper(true, DTaskTypes::NORMAL);
    $taskWrapper = $taskWrapperHelper['taskWrapper'];

    $crackerBinaryType = $this->createCrackerBinaryType();
    $crackerBinary = $this->createCrackerBinary($crackerBinaryType);
    $task = $this->createTask($taskWrapper, $crackerBinary, $crackerBinaryType);

    return array_merge($taskWrapperHelper, ["crackerBinaryType" => $crackerBinaryType, "crackerBinary" => $crackerBinary, "task" => $task]);
  }

  /**
   * used to create an object in the database and then register it directly for deletion to be cleaned up after the test
   *
   * @template TModel of AbstractModel
   * @param AbstractModelFactory $factory
   * @param TModel $obj
   * @return TModel
   * @throws Exception
   */
  public function createDatabaseObject(AbstractModelFactory $factory, AbstractModel $obj): AbstractModel {
    $obj = $factory->save($obj);
    $this->registerDatabaseObject($factory, $obj);
    return $obj;
  }

  /**
   * used to just register an already existing database object during the tests to be deleted at the end
   *
   * @param AbstractModelFactory $factory
   * @param AbstractModel $obj
   * @return void
   */
  public function registerDatabaseObject(AbstractModelFactory $factory, AbstractModel $obj): void {
    $this->databaseObjects[] = ["factory" => $factory, "object" => $obj];
  }

  /**
   * used to just register already existing database objects during the tests to be deleted at the end
   *
   * @param AbstractModelFactory $factory
   * @param array $objects
   * @return void
   */
  public function registerDatabaseObjects(AbstractModelFactory $factory, array $objects): void {
    foreach ($objects as $object) {
      $this->databaseObjects[] = ["factory" => $factory, "object" => $object];
    }
  }

  /**
   * Serves a file with the given content through a local HTTP server, so tests
   * can use a working download url without external network access. The server
   * runs until tearDown() shuts it down.
   */
  protected function serveHttpFile(string $filename, string $content): string {
    // pick a free port
    $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
    $address = stream_socket_get_name($socket, false);
    fclose($socket);
    $docroot = sys_get_temp_dir() . '/hashtopolis-http-' . uniqid();
    mkdir($docroot);
    file_put_contents($docroot . '/' . $filename, $content);
    $proc = proc_open(
      ['php', '-S', $address, '-t', $docroot],
      [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']],
      $pipes
    );
    // wait until the server responds
    $deadline = microtime(true) + 10;
    while (microtime(true) < $deadline) {
      $conn = @fsockopen('127.0.0.1', parse_url('http://' . $address, PHP_URL_PORT), $errno, $errstr, 0.2);
      if ($conn !== false) {
        fclose($conn);
        $this->httpFileServers[] = ['proc' => $proc, 'docroot' => $docroot];
        return 'http://' . $address . '/' . $filename;
      }
      usleep(50000);
    }
    throw new RuntimeException('Local HTTP file server did not come up in time');
  }
}
