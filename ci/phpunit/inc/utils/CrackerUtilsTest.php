<?php

namespace Hashtopolis\inc\utils;

use Exception;
use Hashtopolis\dba\AbstractModel;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\dba\models\CrackerBinary;
use Hashtopolis\dba\models\CrackerBinaryType;
use Hashtopolis\dba\models\CrackerBinaryHashtype;
use Hashtopolis\dba\models\CrackerBinaryHashtypeFactory;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\dba\models\Hashlist;
use Hashtopolis\dba\models\BackgroundJob;
use Hashtopolis\dba\models\Task;
use Hashtopolis\dba\models\TaskWrapper;
use Hashtopolis\dba\models\Pretask;
use Hashtopolis\inc\Util;
use Hashtopolis\inc\defines\DDirectories;
use Hashtopolis\inc\apiv2\error\HttpConflict;
use Hashtopolis\inc\apiv2\error\HttpError;
use Hashtopolis\inc\HTException;
use Hashtopolis\TestBase;
use Override;
use PDOException;
use PHPUnit\Framework\Attributes\TestWith;
use ReflectionProperty;

require_once(dirname(__FILE__) . '/../../TestBase.php');
require_once(dirname(__FILE__) . '/../../../../src/inc/startup/include.php');

/**
 * Unit tests for CrackerUtils.
 * setUp creates a CrackerBinaryType and one CrackerBinary to use as fixtures.
 * TestBase::tearDown() cleans them up in reverse registration order (binary before type).
 */
final class CrackerUtilsTest extends TestBase {
  private ?AbstractModel $type = null;
  private ?AbstractModel $binary = null;
  private string|false $savedBackendUrl = false;
  private ?CrackerBinaryType $crackerBinaryTypeTestCrackerutilsType = null;
  private ?CrackerBinary $crackerBinaryTypeTestCracker = null;

  // Creates a CrackerBinaryType and one CrackerBinary before each test.
  // These records provide valid IDs for the "happy path" tests and a known
  // duplicate name for the conflict test.
  protected function setUp(): void {
    parent::setUp();
    $this->savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=http://localhost:8080/api/v2');
    $this->crackerBinaryTypeTestCrackerutilsType = new CrackerBinaryType(null, 'test-crackerutils-type', 1);
    $this->type = $this->createDatabaseObject(
      Factory::getCrackerBinaryTypeFactory(),
      $this->crackerBinaryTypeTestCrackerutilsType
    );
    $this->crackerBinaryTypeTestCracker = new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://example.com', 'testcracker', null, 1);
    $this->binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      $this->crackerBinaryTypeTestCracker
    );
  }

  #[Override]
  protected function tearDown(): void {
    try {
      parent::tearDown();
    }
    finally {
      if ($this->savedBackendUrl === false) {
        putenv('HASHTOPOLIS_BACKEND_URL');
      }
      else {
        putenv('HASHTOPOLIS_BACKEND_URL=' . $this->savedBackendUrl);
      }
    }
  }

  /**
   * Verifies that getBinaries() returns the correct array of cracker binaries when the ID
   * matches the record created in setUp.
   */
  public function testGetBinariesValidIdReturnsBinaries(): void {
    $crackerBinaryType = CrackerUtils::getBinaryType($this->type->getId());
    $results = [
      $this->crackerBinaryTypeTestCracker
    ];
    $this->assertEquals($results, CrackerUtils::getBinaries($crackerBinaryType));
  }

  /**
   * Verifies that getBinariesTypes() contains an expected sub array of cracker binaries when the ID
   * matches the record created in setUp.
   */
  public function testGetBinariesTypesValidIdReturnsBinaries(): void {
    $crackerBinaryTypes = CrackerUtils::getBinaryTypes();

    $resultsSubArrayExpected = [
      $this->crackerBinaryTypeTestCrackerutilsType
    ];

    // checks if test objects in array in $resultsSubArrayExpected have the exact same property values
    // as CrackerUtils::getBinaryTypes() array
    foreach ($resultsSubArrayExpected as $expectedObject) {
      $this->assertContainsEquals($expectedObject, $crackerBinaryTypes);
    }
  }

  // Verifies that getBinary() throws HTException when the ID does not match
  // any row — the caller must handle the "binary not found" case.
  public function testGetBinaryInvalidIdThrowsHTException(): void {
    $this->expectException(HTException::class);
    CrackerUtils::getBinary(99999);
  }

  // Verifies that getBinaryType() throws HTException when the ID does not match
  // any row — the caller must handle the "type not found" case.
  public function testGetBinaryTypeInvalidIdThrowsHTException(): void {
    $this->expectException(HTException::class);
    CrackerUtils::getBinaryType(99999);
  }

  // Verifies that getBinary() returns the correct CrackerBinary when the ID
  // matches the record created in setUp.
  public function testGetBinaryValidIdReturnsBinary(): void {
    $result = CrackerUtils::getBinary($this->binary->getId());
    $this->assertSame($this->binary->getId(), $result->getId());
  }

  // Verifies that getBinaryType() returns the correct CrackerBinaryType when
  // the ID matches the record created in setUp.
  public function testGetBinaryTypeValidIdReturnsBinaryType(): void {
    $result = CrackerUtils::getBinaryType($this->type->getId());
    $this->assertSame($this->type->getId(), $result->getId());
  }

  // Verifies that createBinaryType() throws HttpError when an empty string is
  // passed as the type name — an empty name is not a valid cracker identifier.
  public function testCreateBinaryTypeEmptyNameThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryType('');
  }

  // Verifies that createBinaryType() rejects a type name which is not lower
  // case, e.g. 'Hashcat': its binaries would never be recognized as hashcat
  // binaries, as those are identified by the exact type name.
  public function testCreateBinaryTypeUpperCaseNameThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryType('Hashcat');
  }

  // Verifies that createBinaryType() is created normally, when type name is valid
  public function testCreateBinaryTypeValidTypeName(): void {
    $result = CrackerUtils::createBinaryType(CrackerUtils::HASHCAT_BINARY_TYPE . '_only_for_unit_test');
    $this->assertEquals($result, CrackerUtils::getBinaryType($result->getId()));
    CrackerUtils::deleteBinaryType($result->getId());
  }

  // Verifies that lower case type names pass the type name validation and
  // every name containing an upper case letter is rejected.
  public function testValidateBinaryTypeName(): void {
    CrackerUtils::validateBinaryTypeName(CrackerUtils::HASHCAT_BINARY_TYPE);
    CrackerUtils::validateBinaryTypeName('generic');
    CrackerUtils::validateBinaryTypeName('hashcat-legacy 6.2_beta');
    CrackerUtils::validateBinaryTypeName('john-ärger');
    foreach (['Hashcat', 'HASHCAT', 'hashCat', 'Generic', 'john-Ärger'] as $typeName) {
      try {
        CrackerUtils::validateBinaryTypeName($typeName);
        $this->fail("Expected HttpError for type name '$typeName'");
      }
      catch (HttpError) {
        $this->addToAssertionCount(1);
      }
    }
  }

  // Verifies that createBinaryType() throws HttpConflict when a type with the
  // same name already exists in the database (setUp created "test-crackerutils-type").
  public function testCreateBinaryTypeDuplicateNameThrowsHttpConflict(): void {
    $this->expectException(HttpConflict::class);
    CrackerUtils::createBinaryType('test-crackerutils-type');
  }

  // Verifies that createBinary() throws HttpError when any required field is
  // empty. Uses a valid type ID so the method reaches the field validation.
  public function testCreateBinaryEmptyVersionThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinary('', 'testcracker', 'http://example.com', $this->type->getId(), 1);
  }

  // Verifies that createBinary() rejects a download url the server cannot
  // fetch, and that the failed creation leaves no binary and no partial
  // archive behind.
  public function testCreateBinaryUnreachableUrlRollsBack(): void {
    $countBefore = $this->countBinariesOfType($this->type->getId());
    try {
      CrackerUtils::createBinary('9.9.9', 'testcracker', 'http://127.0.0.1:1/cracker.7z', $this->type->getId(), 1);
      $this->fail('Expected HttpError for an unreachable download url');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('Failed to download the archive from the download url', $e->getMessage());
    }
    $this->assertEquals($countBefore, $this->countBinariesOfType($this->type->getId()));
    $this->assertEmpty(glob(CrackerUtils::getCrackersPath() . '*_test-crackerutils-type-9.9.9.7z'));
  }

  // Verifies that createBinary() only accepts http and https download urls,
  // so the server cannot be pointed at local files or stream wrappers.
  public function testCreateBinaryInvalidSchemeThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinary('9.9.9', 'testcracker', 'file:///etc/passwd', $this->type->getId(), 1);
  }

  // Verifies the full happy path: createBinary() creates and returns a new
  // CrackerBinary when all fields are valid, and downloads a local copy of the
  // archive from the download url.
  public function testCreateBinaryValidInputCreatesBinary(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'downloaded-content');
    $b = CrackerUtils::createBinary('9.9.9', 'newcracker', $url, $this->type->getId(), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);
    $this->assertSame('9.9.9', $b->getVersion());
    // the server downloaded and stored a local copy of the archive
    $copy = CrackerUtils::getCrackersPath() . $b->getId() . '_test-crackerutils-type-9.9.9.7z';
    $this->assertFileExists($copy);
    $this->assertEquals(self::SEVEN_ZIP_MAGIC . 'downloaded-content', file_get_contents($copy));
    CrackerUtils::deleteBinary($b->getId());
  }

  private const SEVEN_ZIP_MAGIC = "\x37\x7A\xBC\xAF\x27\x1C";

  private function getImportPath(): string {
    return Factory::getStoredValueFactory()->get(DDirectories::IMPORT)->getVal() . '/';
  }

  private function countBinariesOfType(int $typeId): int {
    $qF = new QueryFilter(CrackerBinary::CRACKER_BINARY_TYPE_ID, $typeId, '=');
    return sizeof(Factory::getCrackerBinaryFactory()->filter([Factory::FILTER => $qF]));
  }

  // Verifies the full happy path: createBinaryFromUpload() with sourceType 'import'
  // moves the archive from the import directory to the crackers directory, composes
  // the server-side filename and sets the download url to the download endpoint.
  public function testCreateBinaryFromUploadImportSource(): void {
    $name = 'test-archive-' . uniqid() . '.7z';
    $content = self::SEVEN_ZIP_MAGIC . 'test-content';
    file_put_contents($this->getImportPath() . $name, $content);
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

    $this->assertEquals('test-crackerutils-type-7.2.7.7z', $b->getFilename());
    $this->assertEquals(Util::buildBackendBaseUrl() . '/api/download.php/crackerBinary/' . $b->getId(), $b->getDownloadUrl());
    $archive = CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename();
    $this->assertFileExists($archive);
    $this->assertEquals($content, file_get_contents($archive));
    $this->assertFileDoesNotExist($this->getImportPath() . $name);

    unlink($archive);
  }

  // Verifies the full happy path: createBinaryFromUpload() with sourceType 'inline'
  // stores the base64 decoded archive in the crackers directory.
  public function testCreateBinaryFromUploadInlineSource(): void {
    $content = self::SEVEN_ZIP_MAGIC . 'inline-content';
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'inline', base64_encode($content), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

    $this->assertEquals('test-crackerutils-type-7.2.7.7z', $b->getFilename());
    $this->assertStringEndsWith('/api/download.php/crackerBinary/' . $b->getId(), $b->getDownloadUrl());
    $archive = CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename();
    $this->assertFileExists($archive);
    $this->assertEquals($content, file_get_contents($archive));

    unlink($archive);
  }

  /**
   * Verifies the case, when createBinaryFromUpload() with sourceType 'import' is called
   * and space is in file name, then an HttpError is thrown
   */
  public function testCreateBinaryFromUploadImportSpaceInFileNameThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('8.1.0', 'testcracker_not_exists', $this->type->getId(), 'import', 'not valid base 64 file.7z', 1);
  }

  // Verifies that the download url of a locally stored binary includes the
  // deployment subpath of the backend url, so agents reach the download
  // endpoint on servers which are not served from the root.
  public function testCreateBinaryFromUploadSubpathBackendUrl(): void {
    $savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    putenv('HASHTOPOLIS_BACKEND_URL=https://example.com/hashtopolis/api/v2');
    try {
      $name = 'test-archive-' . uniqid() . '.7z';
      file_put_contents($this->getImportPath() . $name, self::SEVEN_ZIP_MAGIC . 'subpath-content');
      $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
      $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

      $this->assertEquals('https://example.com/hashtopolis/api/download.php/crackerBinary/' . $b->getId(), $b->getDownloadUrl());

      unlink(CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename());
    }
    finally {
      if ($savedBackendUrl === false) {
        putenv('HASHTOPOLIS_BACKEND_URL');
      }
      else {
        putenv('HASHTOPOLIS_BACKEND_URL=' . $savedBackendUrl);
      }
    }
  }

  // A missing or invalid public backend URL is detected before the archive or
  // database record is stored, and a request Host header cannot replace it.
  public function testCreateBinaryFromUploadInvalidBackendUrlHasNoSideEffects(): void {
    $savedBackendUrl = getenv('HASHTOPOLIS_BACKEND_URL');
    $countBefore = $this->countBinariesOfType($this->type->getId());
    $_SERVER['HTTP_HOST'] = 'attacker.example';
    putenv('HASHTOPOLIS_BACKEND_URL=ftp://configured.example/api/v2');
    try {
      try {
        CrackerUtils::createBinaryFromUpload('8.8.8', 'testcracker', $this->type->getId(), 'inline', base64_encode(self::SEVEN_ZIP_MAGIC), 1);
        $this->fail('Expected invalid backend URL configuration to reject the upload');
      }
      catch (\Exception $e) {
        $this->assertStringContainsString('configured backend URL is invalid', $e->getMessage());
      }
      $this->assertEquals($countBefore, $this->countBinariesOfType($this->type->getId()));
      $this->assertEmpty(glob(CrackerUtils::getCrackersPath() . '*_test-crackerutils-type-8.8.8.7z'));
    }
    finally {
      if ($savedBackendUrl === false) {
        putenv('HASHTOPOLIS_BACKEND_URL');
      }
      else {
        putenv('HASHTOPOLIS_BACKEND_URL=' . $savedBackendUrl);
      }
    }
  }

  // Verifies that the composed archive filename sanitizes all characters which are
  // problematic in file names.
  public function testCreateBinaryFromUploadSanitizesFilename(): void {
    $type = $this->createDatabaseObject(
      Factory::getCrackerBinaryTypeFactory(),
      new CrackerBinaryType(null, 'weird cracker name!', 1)
    );
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $type->getId(), 'inline', base64_encode(self::SEVEN_ZIP_MAGIC), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

    $this->assertEquals('weird-cracker-name--7.2.7.7z', $b->getFilename());
    unlink(CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename());
  }

  // Verifies that createBinaryFromUpload() rejects an unsupported sourceType.
  public function testCreateBinaryFromUploadInvalidSourceTypeThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'bogus', 'data', 1);
  }

  // Verifies that createBinaryFromUpload() rejects an empty version.
  public function testCreateBinaryFromUploadEmptyVersionThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('', 'testcracker', $this->type->getId(), 'inline', base64_encode(self::SEVEN_ZIP_MAGIC), 1);
  }

  // Verifies that createBinaryFromUpload() rejects missing sourceData.
  public function testCreateBinaryFromUploadEmptySourceDataThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'inline', '', 1);
  }

  // Verifies that createBinaryFromUpload() rejects sourceData which is not valid base64.
  public function testCreateBinaryFromUploadInvalidBase64ThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'inline', '!!!no-base64!!!', 1);
  }

  // Verifies that an inline archive which cannot be decoded with sufficient
  // memory headroom is rejected before a database row or file is created.
  public function testCreateBinaryFromUploadInlineTooLargeHasNoSideEffects(): void {
    $memoryLimit = ini_get('memory_limit');
    $countBefore = $this->countBinariesOfType($this->type->getId());
    $testLimit = memory_get_usage(true) + 16 * 1024 * 1024;
    try {
      if (ini_set('memory_limit', (string)$testLimit) === false) {
        $this->markTestSkipped('memory_limit cannot be changed in this environment');
      }
      try {
        CrackerUtils::createBinaryFromUpload('8.8.8', 'testcracker', $this->type->getId(), 'inline', base64_encode(self::SEVEN_ZIP_MAGIC), 1);
        $this->fail('Expected the inline archive to exceed the safe memory allowance');
      }
      catch (HttpError $e) {
        $this->assertStringContainsString('inline archive is too large', $e->getMessage());
      }
      $this->assertEquals($countBefore, $this->countBinariesOfType($this->type->getId()));
      $this->assertEmpty(glob(CrackerUtils::getCrackersPath() . '*_test-crackerutils-type-8.8.8.7z'));
    }
    finally {
      ini_set('memory_limit', (string)$memoryLimit);
    }
  }

  // Verifies that createBinaryFromUpload() only allows http and https urls, so no
  // local files or stream wrappers can be fetched by the server.
  public function testCreateBinaryFromUploadUrlSchemeThrowsHttpError(): void {
    $this->expectException(HttpError::class);
    CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'url', 'file:///etc/passwd', 1);
  }

  // Verifies that a non-7z archive is rejected and the import file is restored and
  // no leftover binary or archive remains.
  public function testCreateBinaryFromUploadImportNot7zRollsBack(): void {
    $name = 'test-archive-' . uniqid() . '.txt';
    file_put_contents($this->getImportPath() . $name, 'not-a-7z-archive');
    $countBefore = $this->countBinariesOfType($this->type->getId());

    try {
      CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
      $this->fail('Expected HttpError for a non-7z archive');
    }
    catch (HttpError $e) {
      // expected
    }

    $this->assertEquals($countBefore, $this->countBinariesOfType($this->type->getId()));
    $this->assertFileExists($this->getImportPath() . $name);
    $this->assertEmpty(glob(CrackerUtils::getCrackersPath() . '*_test-crackerutils-type-7.2.7.7z'));

    unlink($this->getImportPath() . $name);
  }

  // Verifies that a missing import file results in an error and no leftover binary.
  public function testCreateBinaryFromUploadImportFileMissingRollsBack(): void {
    $countBefore = $this->countBinariesOfType($this->type->getId());

    try {
      CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', 'does-not-exist-' . uniqid() . '.7z', 1);
      $this->fail('Expected HttpError for a missing import file');
    }
    catch (HttpError $e) {
      // expected
    }

    $this->assertEquals($countBefore, $this->countBinariesOfType($this->type->getId()));
  }

  // Verifies that deleteBinary() removes the locally stored archive of the binary.
  public function testDeleteBinaryRemovesLocalArchive(): void {
    $name = 'test-archive-' . uniqid() . '.7z';
    file_put_contents($this->getImportPath() . $name, self::SEVEN_ZIP_MAGIC . 'to-be-deleted');
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);
    $archive = CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename();
    $this->assertFileExists($archive);

    CrackerUtils::deleteBinary($b->getId());

    $this->assertFileDoesNotExist($archive);
    $this->assertNull(Factory::getCrackerBinaryFactory()->get($b->getId()));
  }

  // Verifies that deleteBinary() also removes the local copy which was
  // downloaded from the download url of an externally referenced binary.
  public function testDeleteBinaryRemovesDownloadedLocalCopy(): void {
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '3.0.0', 'http://example.com/cracker.7z', 'testcracker', null, 1)
    );
    $copy = CrackerUtils::getCrackersPath() . $binary->getId() . '_test-crackerutils-type-3.0.0.7z';
    file_put_contents($copy, self::SEVEN_ZIP_MAGIC . 'downloaded-local-copy');
    $this->assertFileExists($copy);

    CrackerUtils::deleteBinary($binary->getId());

    $this->assertFileDoesNotExist($copy);
  }

  // Verifies that deleteBinaryType() removes the archives of all locally stored
  // binaries of the type.
  public function testDeleteBinaryTypeRemovesLocalArchives(): void {
    $type = $this->createDatabaseObject(
      Factory::getCrackerBinaryTypeFactory(),
      new CrackerBinaryType(null, 'type2-' . uniqid(), 1)
    );
    $name = 'test-archive-' . uniqid() . '.7z';
    file_put_contents($this->getImportPath() . $name, self::SEVEN_ZIP_MAGIC . 'to-be-deleted');
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $type->getId(), 'import', $name, 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);
    $archive = CrackerUtils::getCrackersPath() . $b->getId() . '_' . $b->getFilename();
    $this->assertFileExists($archive);

    CrackerUtils::deleteBinaryType($type->getId());

    $this->assertFileDoesNotExist($archive);
    $this->assertEquals(0, $this->countBinariesOfType($type->getId()));
  }

  // Verifies that the download url of a locally stored binary cannot be changed.
  public function testUpdateBinaryRejectsUrlChangeForLocalBinary(): void {
    $name = 'test-archive-' . uniqid() . '.7z';
    file_put_contents($this->getImportPath() . $name, self::SEVEN_ZIP_MAGIC . 'local');
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

    try {
      CrackerUtils::updateBinary('8.0.0', 'testcracker', 'http://other.example.com/hc.7z', $b->getId());
      $this->fail('Expected HTException when changing the url of a local binary');
    }
    catch (HTException $e) {
      $this->assertStringContainsString('locally stored', $e->getMessage());
    }

    $reloaded = Factory::getCrackerBinaryFactory()->get($b->getId());
    $this->assertEquals($b->getDownloadUrl(), $reloaded->getDownloadUrl());
    CrackerUtils::deleteBinary($b->getId());
  }

  // Verifies that a locally stored binary can still be updated as long as the
  // download url is not changed.
  public function testUpdateBinaryAllowsUnchangedUrlForLocalBinary(): void {
    $name = 'test-archive-' . uniqid() . '.7z';
    file_put_contents($this->getImportPath() . $name, self::SEVEN_ZIP_MAGIC . 'local');
    $b = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'import', $name, 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $b);

    CrackerUtils::updateBinary('8.0.0', 'testcracker', $b->getDownloadUrl(), $b->getId());

    $reloaded = Factory::getCrackerBinaryFactory()->get($b->getId());
    $this->assertEquals('8.0.0', $reloaded->getVersion());
    $this->assertEquals($b->getDownloadUrl(), $reloaded->getDownloadUrl());
    CrackerUtils::deleteBinary($b->getId());
  }

  // Verifies that changing the download url of an externally referenced binary
  // re-downloads the local copy from it, and that a failed download rolls the
  // update back so nothing is changed and the previous copy is kept.
  public function testUpdateBinaryUrlChangeRollsBackOnFailedDownload(): void {
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://127.0.0.1:1/original.7z', 'testcracker', null, 1)
    );
    $copy = CrackerUtils::getCrackersPath() . $binary->getId() . '_test-crackerutils-type-1.0.0.7z';
    file_put_contents($copy, self::SEVEN_ZIP_MAGIC . 'previous-local-copy');

    try {
      CrackerUtils::updateBinary('2.0.0', 'newcracker', 'http://127.0.0.1:1/changed.7z', $binary->getId());
      $this->fail('Expected HttpError for a failed download from the changed url');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('Failed to download the archive from the download url', $e->getMessage());
    }

    // the update was rolled back
    $reloaded = Factory::getCrackerBinaryFactory()->get($binary->getId());
    $this->assertEquals('1.0.0', $reloaded->getVersion());
    $this->assertEquals('http://127.0.0.1:1/original.7z', $reloaded->getDownloadUrl());
    $this->assertEquals('testcracker', $reloaded->getBinaryName());
    // the previous local copy is still there, unchanged
    $this->assertFileExists($copy);
    $this->assertEquals(self::SEVEN_ZIP_MAGIC . 'previous-local-copy', file_get_contents($copy));
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that a changed download url of a url-referenced binary has to be
  // an http or https url.
  public function testUpdateBinaryUrlChangeInvalidSchemeThrowsHttpError(): void {
    try {
      CrackerUtils::updateBinary('2.0.0', 'testcracker', 'file:///etc/passwd', $this->binary->getId());
      $this->fail('Expected HttpError for an invalid download url scheme');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('Only http and https download urls are supported!', $e->getMessage());
    }
    // nothing was changed
    $reloaded = Factory::getCrackerBinaryFactory()->get($this->binary->getId());
    $this->assertEquals('http://example.com', $reloaded->getDownloadUrl());
  }

  // Verifies that updating a binary without changing its download url does
  // not re-download the local copy, the copy tracks the download url.
  public function testUpdateBinaryUnchangedUrlKeepsLocalCopy(): void {
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://127.0.0.1:1/unreachable.7z', 'testcracker', null, 1)
    );
    $copy = CrackerUtils::getCrackersPath() . $binary->getId() . '_test-crackerutils-type-1.0.0.7z';
    file_put_contents($copy, self::SEVEN_ZIP_MAGIC . 'kept-local-copy');

    // the url is not changed, so no download happens even though it is unreachable
    CrackerUtils::updateBinary('2.0.0', 'newcracker', 'http://127.0.0.1:1/unreachable.7z', $binary->getId());

    $reloaded = Factory::getCrackerBinaryFactory()->get($binary->getId());
    $this->assertEquals('2.0.0', $reloaded->getVersion());
    $this->assertEquals('newcracker', $reloaded->getBinaryName());
    // the local copy is untouched, still under the filename of its version
    $this->assertFileExists($copy);
    $this->assertEquals(self::SEVEN_ZIP_MAGIC . 'kept-local-copy', file_get_contents($copy));
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that binaries can only be created in access groups the user is a
  // member of.
  public function testCreateBinaryRequiresGroupMembership(): void {
    $group = $this->createAccessGroup('ag-crackerutils-member');
    $user = $this->createUser('crackerutils-member-user');
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'content');

    try {
      CrackerUtils::createBinary('1.0.0', 'testcracker', $url, $this->type->getId(), $group->getId(), $user);
      $this->fail('Expected HttpError when the user is not a member of the access group');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('no rights', $e->getMessage());
    }

    $this->createDatabaseObject(
      Factory::getAccessGroupUserFactory(),
      new AccessGroupUser(null, $group->getId(), $user->getId())
    );
    $binary = CrackerUtils::createBinary('1.0.0', 'testcracker', $url, $this->type->getId(), $group->getId(), $user);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->assertEquals($group->getId(), $binary->getAccessGroupId());
    // also removes the downloaded local copy of the archive
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that uploads can only be created in access groups the user is a
  // member of.
  public function testCreateBinaryFromUploadRequiresGroupMembership(): void {
    $group = $this->createAccessGroup('ag-crackerutils-upload');
    $user = $this->createUser('crackerutils-upload-user');
    $archivePattern = CrackerUtils::getCrackersPath() . '*_test-crackerutils-type-1.0.0.7z';
    $archivesBefore = glob($archivePattern) ?: [];

    try {
      CrackerUtils::createBinaryFromUpload(
        '1.0.0',
        'testcracker',
        $this->type->getId(),
        'inline',
        base64_encode(self::SEVEN_ZIP_MAGIC . 'content'),
        $group->getId(),
        $user
      );
      $this->fail('Expected HttpError when the user is not a member of the access group');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('no rights', $e->getMessage());
    }
    $this->assertSame($archivesBefore, glob($archivePattern) ?: []);

    $this->createDatabaseObject(
      Factory::getAccessGroupUserFactory(),
      new AccessGroupUser(null, $group->getId(), $user->getId())
    );
    $binary = CrackerUtils::createBinaryFromUpload(
      '1.0.0',
      'testcracker',
      $this->type->getId(),
      'inline',
      base64_encode(self::SEVEN_ZIP_MAGIC . 'content'),
      $group->getId(),
      $user
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);
    $this->assertEquals($group->getId(), $binary->getAccessGroupId());
    unlink(CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $binary->getFilename());
  }

  // Verifies that creation with a group that does not exist is rejected.
  public function testCreateBinaryRejectsInvalidGroup(): void {
    try {
      CrackerUtils::createBinary('1.0.0', 'testcracker', 'http://example.com/hc.7z', $this->type->getId(), 99999999, $this->adminUser);
      $this->fail('Expected HttpError for a non existing access group');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('Invalid access group', $e->getMessage());
    }
  }

  // Verifies that moving a binary to another group requires membership of the
  // current and of the new group.
  public function testChangeAccessGroupRequiresMembershipOfBothGroups(): void {
    $group1 = $this->createAccessGroup('ag-crackerutils-move-1');
    $group2 = $this->createAccessGroup('ag-crackerutils-move-2');
    $user = $this->createUser('crackerutils-move-user');
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group1->getId(), $user->getId()));
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://example.com/hc.7z', 'testcracker', null, $group1->getId())
    );

    // the user is not a member of the new group
    try {
      CrackerUtils::changeAccessGroup($binary->getId(), $group2->getId(), $user);
      $this->fail('Expected HttpError when the user is not a member of the new group');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('No access to this group', $e->getMessage());
    }

    $otherUser = $this->createUser('crackerutils-move-user-2');
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group2->getId(), $otherUser->getId()));
    // the other user is not a member of the current group of the binary
    try {
      CrackerUtils::changeAccessGroup($binary->getId(), $group2->getId(), $otherUser);
      $this->fail('Expected HttpError when the user is not a member of the current group');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('No access to this group', $e->getMessage());
    }

    $this->assertEquals($group1->getId(), Factory::getCrackerBinaryFactory()->get($binary->getId())->getAccessGroupId());
  }

  // Verifies that a binary can be moved to another group the user is a member of.
  public function testChangeAccessGroupMovesBinary(): void {
    $group1 = $this->createAccessGroup('ag-crackerutils-move-ok-1');
    $group2 = $this->createAccessGroup('ag-crackerutils-move-ok-2');
    $user = $this->createUser('crackerutils-move-ok-user');
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group1->getId(), $user->getId()));
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $group2->getId(), $user->getId()));
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'move-content');
    $binary = CrackerUtils::createBinary('1.0.0', 'testcracker', $url, $this->type->getId(), $group1->getId());
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    CrackerUtils::changeAccessGroup($binary->getId(), $group2->getId(), $user);

    $this->assertEquals($group2->getId(), Factory::getCrackerBinaryFactory()->get($binary->getId())->getAccessGroupId());
    // also removes the downloaded local copy of the archive
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Returns the hashcat cracker binary type (whose hashtypes are populated by
  // a scan of the binary), creating it first when the initial data does not
  // contain it.
  private function hashcatType(): CrackerBinaryType {
    $qF = new QueryFilter(CrackerBinaryType::TYPE_NAME, CrackerUtils::HASHCAT_BINARY_TYPE, "=");
    $type = Factory::getCrackerBinaryTypeFactory()->filter([Factory::FILTER => $qF], true);
    if ($type === null) {
      $type = $this->createDatabaseObject(Factory::getCrackerBinaryTypeFactory(), new CrackerBinaryType(null, CrackerUtils::HASHCAT_BINARY_TYPE, 1));
    }
    return $type;
  }

  /**
   * @return int number of pending scan jobs of the given binary
   */
  private function pendingScanJobCount(int $binaryId): int {
    $count = 0;
    foreach (Factory::getBackgroundJobFactory()->filter([Factory::FILTER => new QueryFilter(BackgroundJob::JOB_TYPE, 'scan_cracker', "=")]) as $job) {
      $payload = json_decode($job->getPayload() ?? "{}", true);
      if (($payload[CrackerBinary::CRACKER_BINARY_ID] ?? null) === $binaryId && $job->getStatus() == 0) {
        $count++;
      }
    }
    return $count;
  }

  /**
   * Deletes the scan jobs of the given binary, so no pending job of the test
   * binaries is left behind.
   */
  private function cleanupScanJobs(int $binaryId): void {
    foreach (Factory::getBackgroundJobFactory()->filter([Factory::FILTER => new QueryFilter(BackgroundJob::JOB_TYPE, 'scan_cracker', "=")]) as $job) {
      $payload = json_decode($job->getPayload() ?? "{}", true);
      if (($payload[CrackerBinary::CRACKER_BINARY_ID] ?? null) === $binaryId) {
        Factory::getBackgroundJobFactory()->delete($job);
      }
    }
  }

  private function associatedHashtypeIds(int $binaryId): array {
    $ids = [];
    foreach (CrackerUtils::getHashtypesOfBinary($binaryId) as $hashtype) {
      $ids[] = $hashtype->getId();
    }
    sort($ids);
    return $ids;
  }

  // Verifies that a newly created hashcat binary starts without hashtype
  // associations and gets a scan of its supported hash-modes queued, which
  // is the only way its associations are populated.
  public function testCreateBinaryHashcatTypeEnqueuesScan(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'hashtype-content');
    $binary = CrackerUtils::createBinary('9.9.9', 'newcracker', $url, $this->hashcatType()->getId(), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(1, $this->pendingScanJobCount($binary->getId()));
    // also removes the downloaded local copy of the archive
    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  // Verifies that a binary of a non-hashcat type is created without any
  // hashtype associations and without a queued scan, its supported hashtypes
  // have to be associated manually.
  public function testCreateBinaryNonHashcatTypeAssociatesNoHashtypes(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'generic-content');
    $binary = CrackerUtils::createBinary('9.9.9', 'newcracker', $url, $this->type->getId(), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(0, $this->pendingScanJobCount($binary->getId()));
    // the user can then associate hashtypes with the generic binary manually
    $hashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($binary->getId(), $hashtype->getId());
    $this->assertEquals([$hashtype->getId()], $this->associatedHashtypeIds($binary->getId()));
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that an uploaded hashcat binary also starts without hashtype
  // associations and gets a scan queued.
  public function testCreateBinaryFromUploadHashcatTypeEnqueuesScan(): void {
    $content = self::SEVEN_ZIP_MAGIC . 'hashtype-content';
    $binary = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->hashcatType()->getId(), 'inline', base64_encode($content), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(1, $this->pendingScanJobCount($binary->getId()));

    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  // Verifies that an uploaded binary of a non-hashcat type is created without
  // any hashtype associations.
  public function testCreateBinaryFromUploadNonHashcatTypeAssociatesNoHashtypes(): void {
    $content = self::SEVEN_ZIP_MAGIC . 'generic-content';
    $binary = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->type->getId(), 'inline', base64_encode($content), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    unlink(CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $binary->getFilename());
  }

  // Verifies that getHashtypesOfBinary() returns exactly the hashtypes which
  // are associated with the binary.
  public function testGetHashtypesOfBinary(): void {
    $hashtype1 = $this->createHashType();
    $hashtype2 = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype1->getId());
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype2->getId());

    $expected = [$hashtype1->getId(), $hashtype2->getId()];
    sort($expected);
    $this->assertEquals($expected, $this->associatedHashtypeIds($this->binary->getId()));
  }

  // Verifies that binarySupportsHashtype() accepts every hashtype for a binary
  // without any associations, the support is unknown and the check must pass.
  public function testBinarySupportsHashtypeWithoutAssociations(): void {
    $hashtype = $this->createHashType();
    $this->assertTrue(CrackerUtils::binarySupportsHashtype($this->binary, $hashtype->getId()));
  }

  // Verifies that binarySupportsHashtype() accepts a hashtype which is
  // associated with the binary.
  public function testBinarySupportsHashtypeAssociated(): void {
    $hashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype->getId());
    $this->assertTrue(CrackerUtils::binarySupportsHashtype($this->binary, $hashtype->getId()));
  }

  // Verifies that binarySupportsHashtype() rejects a hashtype for a binary
  // which has associations, but not for this hashtype.
  public function testBinarySupportsHashtypeNotAssociated(): void {
    $hashtype = $this->createHashType();
    $otherHashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype->getId());
    $this->assertFalse(CrackerUtils::binarySupportsHashtype($this->binary, $otherHashtype->getId()));
  }

  // Verifies that adding the same hashtype twice is rejected with a conflict.
  public function testAddHashtypeToBinaryDuplicateThrowsHttpConflict(): void {
    $hashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype->getId());

    $this->expectException(HttpConflict::class);
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype->getId());
  }

  // Verifies that the database schema enforces the uniqueness of a
  // binary/hashtype pair, so concurrent requests cannot create the same
  // association twice even when they pass the check of the helper.
  public function testDuplicateAssociationIsRejectedByDatabase(): void {
    $hashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype->getId());

    $this->expectException(PDOException::class);
    Factory::getCrackerBinaryHashtypeFactory()->save(
      new CrackerBinaryHashtype(null, $this->binary->getId(), $hashtype->getId())
    );
  }

  // Verifies that associating a hashtype which does not exist is rejected.
  public function testAddHashtypeToBinaryInvalidHashtypeThrowsHTException(): void {
    $this->expectException(HTException::class);
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), 99999999);
  }

  // Verifies that removing an association which does not exist is rejected.
  public function testRemoveHashtypeFromBinaryNotAssociatedThrowsHTException(): void {
    $hashtype = $this->createHashType();

    $this->expectException(HTException::class);
    CrackerUtils::removeHashtypeFromBinary($this->binary->getId(), $hashtype->getId());
  }

  // Verifies that removing an association works and leaves the other
  // associations untouched.
  public function testRemoveHashtypeFromBinary(): void {
    $hashtype1 = $this->createHashType();
    $hashtype2 = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype1->getId());
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype2->getId());

    CrackerUtils::removeHashtypeFromBinary($this->binary->getId(), $hashtype1->getId());

    $this->assertEquals([$hashtype2->getId()], $this->associatedHashtypeIds($this->binary->getId()));
  }

  // Verifies that setHashtypesOfBinary() adds the missing associations,
  // removes the ones which are not in the given list and keeps the rest as
  // they are, all within one call.
  public function testSetHashtypesOfBinaryAppliesTheDifference(): void {
    $keep = $this->createHashType();
    $drop = $this->createHashType();
    $add = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $keep->getId());
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $drop->getId());

    [$added, $removed] = CrackerUtils::setHashtypesOfBinary($this->binary->getId(), [$keep->getId(), $add->getId()]);

    $this->assertSame(1, $added);
    $this->assertSame(1, $removed);
    $this->assertEquals([$keep->getId(), $add->getId()], $this->associatedHashtypeIds($this->binary->getId()));
  }

  // Verifies that setHashtypesOfBinary() reports nothing to do when the
  // associations already match the wanted list.
  public function testSetHashtypesOfBinaryIsANoOpForMatchingList(): void {
    $hashtype1 = $this->createHashType();
    $hashtype2 = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype1->getId());
    CrackerUtils::addHashtypeToBinary($this->binary->getId(), $hashtype2->getId());

    [$added, $removed] = CrackerUtils::setHashtypesOfBinary(
      $this->binary->getId(),
      [$hashtype1->getId(), $hashtype2->getId()]
    );

    $this->assertSame(0, $added);
    $this->assertSame(0, $removed);
  }

  // Verifies that checkCrackerBinary() of a hashcat binary which is only
  // referenced by an url downloads the archive and queues a scan of the
  // binary instead of associating anything directly.
  public function testCheckCrackerBinaryUrlBinaryDownloadsAndEnqueuesScan(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'checked-content');
    // binaries of the test are registered for cleanup on tearDown
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->hashcatType()->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );

    CrackerUtils::checkCrackerBinary($binary->getId());

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(1, $this->pendingScanJobCount($binary->getId()));
    $this->cleanupScanJobs($binary->getId());
    unlink(CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->hashcatType()->getTypeName() . '-' . $binary->getVersion() . '.7z');
  }

  // Verifies that checkCrackerBinary() of a non-hashcat binary does not touch
  // its manually associated hashtypes and does not queue a scan.
  public function testCheckCrackerBinaryNonHashcatKeepsAssociations(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'checked-content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );
    $hashtype = $this->createHashType();
    CrackerUtils::addHashtypeToBinary($binary->getId(), $hashtype->getId());

    CrackerUtils::checkCrackerBinary($binary->getId());

    $this->assertEquals([$hashtype->getId()], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(0, $this->pendingScanJobCount($binary->getId()));
    unlink(CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z');
  }

  // Verifies that checkCrackerBinary() of a locally stored hashcat binary
  // does not download anything and queues a scan of the binary.
  public function testCheckCrackerBinaryLocalBinaryEnqueuesScan(): void {
    $content = self::SEVEN_ZIP_MAGIC . 'checked-local-content';
    $binary = CrackerUtils::createBinaryFromUpload('7.2.7', 'testcracker', $this->hashcatType()->getId(), 'inline', base64_encode($content), 1);
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    CrackerUtils::checkCrackerBinary($binary->getId());

    $this->assertEquals([], $this->associatedHashtypeIds($binary->getId()));
    $this->assertSame(1, $this->pendingScanJobCount($binary->getId()));
    CrackerUtils::deleteBinary($binary->getId());
    $this->cleanupScanJobs($binary->getId());
  }

  // Verifies that storeLocalCopy() waits while another process holds the lock
  // of the binary: concurrent downloads of the same binary (e.g. two rescans,
  // or a rescan and the scan job) share the temporary download file and would
  // otherwise remove or publish each other's partial download.
  public function testStoreLocalCopyWaitsForTheLockOfTheBinary(): void {
    $content = self::SEVEN_ZIP_MAGIC . 'locked-content';
    $url = $this->serveHttpFile('cracker.7z', $content);
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '4.0.0', $url, 'testcracker', null, 1)
    );
    $target = CrackerUtils::getCrackersPath() . $binary->getId() . '_test-crackerutils-type-4.0.0.7z';
    $holdSeconds = 1.5;

    // another process holds the lock of the binary for a while, a loop
    // instead of a single sleep, a sleep can return early on a signal
    $autoload = dirname(__FILE__) . '/../../../../vendor/autoload.php';
    $code = 'require ' . var_export($autoload, true) . ';'
      . '$lock = new ' . Lock::class . '(' . var_export(Lock::CRACKER_BINARY . $binary->getId(), true) . ');'
      . '$lock->getLock(); echo "locked\n";'
      . '$end = microtime(true) + ' . $holdSeconds . '; while (microtime(true) < $end) { usleep(10000); }'
      . '$lock->release();';
    $proc = proc_open(['php', '-d', 'xdebug.mode=off', '-r', $code], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes);
    try {
      // the child's stderr is only read on failure: reading it blocks until the child exited
      $line = fgets($pipes[1]);
      if ($line !== "locked\n") {
        $this->fail('The child process did not get the lock: ' . stream_get_contents($pipes[2]));
      }

      $start = microtime(true);
      CrackerUtils::storeLocalCopy($binary);
      $elapsed = microtime(true) - $start;
    }
    finally {
      proc_close($proc);
    }

    // the download only ran once the other process released the lock
    $this->assertGreaterThan($holdSeconds * 0.8, $elapsed);
    $this->assertSame($content, file_get_contents($target));
    $this->assertFileDoesNotExist($target . '.part');
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that deleting a binary removes its lock file as well.
  public function testDeleteBinaryRemovesLockFile(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'lock-file-content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '5.0.0', $url, 'testcracker', null, 1)
    );
    CrackerUtils::storeLocalCopy($binary);
    $lockFile = dirname(__FILE__) . '/../../../../src/inc/utils/locks/' . Lock::CRACKER_BINARY . $binary->getId();
    $this->assertFileExists($lockFile);
    CrackerUtils::deleteBinary($binary->getId());
    $this->assertFileDoesNotExist($lockFile);
  }

  // Verifies that storeLocalCopy() throws HttpError when the downloaded archive
  // is not a valid 7z archive, and that the temporary file is removed.
  public function testStoreLocalCopyInvalidArchiveThrowsHttpError(): void {
    $url = $this->serveHttpFile('invalid.7z', 'not-a-7z-archive');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );

    $target = CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z';
    $temporary = $target . '.part';

    try {
      CrackerUtils::storeLocalCopy($binary);
      $this->fail('Expected HttpError was not thrown');
    }
    catch (HttpError $e) {
      $this->assertEquals('The archive at the download url is not a valid 7z archive!', $e->getMessage());
      $this->assertFileDoesNotExist($temporary);
    }
    finally {
      CrackerUtils::deleteBinary($binary->getId());
    }
  }

  // Verifies that storeLocalCopy() cleans up the temporary .part file
  // if the download fails.
  public function testStoreLocalCopyCleansUpTemporaryFileOnFailure(): void {
    // use a URL that will fail to trigger the !$success block
    $url = 'http://127.0.0.1:1/nonexistent.7z';
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );
    $target = CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z';
    $temporary = $target . '.part';

    // Create a temporary file to ensure there is something to unlink
    file_put_contents($temporary, 'content');
    $this->assertFileExists($temporary);

    try {
      CrackerUtils::storeLocalCopy($binary);
      $this->fail('Expected HttpError was not thrown');
    }
    catch (HttpError $e) {
      $this->assertStringStartsWith('Failed to download the archive', $e->getMessage());
      // The temporary file should have been removed
      $this->assertFileDoesNotExist($temporary);
    }
    finally {
      CrackerUtils::deleteBinary($binary->getId());
    }
  }

  // Verifies that isSevenZipArchive() returns false when the file cannot be opened.
  public function testIsSevenZipArchiveReturnsFalseForMissingFile(): void {
    $method = new \ReflectionMethod(CrackerUtils::class, 'isSevenZipArchive');
    $this->assertFalse($method->invoke(null, CrackerUtils::getCrackersPath() . '/non_existent_file.7z'));
  }

  // Verifies specifically that an existing temporary file is not an obstacle
  // and is removed during the storeLocalCopy process.
  public function testStoreLocalCopeyRemovesExistingTemporaryFile(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );

    $target = CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z';
    $temporary = $target . '.part';

    // Create a leftover file from a "previous failed run"
    file_put_contents($temporary, 'not-more-required-content');
    $this->assertFileExists($temporary);

    // Run the store process
    CrackerUtils::storeLocalCopy($binary);

    // The final target should exist, and the temporary file should be gone (renamed/deleted)
    $this->assertFileExists($target);
    $this->assertFileDoesNotExist($temporary);

    CrackerUtils::deleteBinary($binary->getId());
  }


  // Verifies that storeLocalCopy() throws HttpError when rename() fails,
  // and that the temporary file is cleaned up.
  public function testStoreLocalCopyThrowsHttpErrorOnRenameFailure(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );
    $target = CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z';

    // Create a directory at the target path to make rename() fail
    mkdir($target);

    try {
      $this->expectException(HttpError::class);
      $this->expectExceptionMessage('Failed to store the downloaded archive!');
      CrackerUtils::storeLocalCopy($binary);
    }
    finally {
      // Cleanup
      rmdir($target);
      CrackerUtils::deleteBinary($binary->getId());
    }
  }

  // Verifies that storeLocalCopy() removes any other existing local copies of the binary
  // (e.g. from previous versions or different download urls).
  public function testStoreLocalCopyRemovesPreviousVersions(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );

    $crackersPath = CrackerUtils::getCrackersPath();
    $binaryId = $binary->getId();

    // Create some dummy "old" files that match the pattern binaryId_*
    $oldFile1 = $crackersPath . $binaryId . '_old1.7z';
    $oldFile2 = $crackersPath . $binaryId . '_old2.7z';
    file_put_contents($oldFile1, 'old content 1');
    file_put_contents($oldFile2, 'old content 2');

    // Run storeLocalCopy
    CrackerUtils::storeLocalCopy($binary);

    // The current target should exist
    $target = $crackersPath . $binaryId . '_' . $this->crackerBinaryTypeTestCrackerutilsType->getTypeName() . '-' . $binary->getVersion() . '.7z';
    $this->assertFileExists($target);

    // The old files should have been removed
    $this->assertFileDoesNotExist($oldFile1, "remove local copies of previous versions or urls of this binary for '$oldFile1' didn't work!");
    $this->assertFileDoesNotExist($oldFile2, "remove local copies of previous versions or urls of this binary for '$oldFile2' didn't work!");

    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that refreshLocalCopy() downloads the archive and enqueues a scan for hashcat binaries.
  public function testRefreshLocalCopyHashcatEnqueuesScan(): void {
    $url = $this->serveHttpFile('cracker.7z', self::SEVEN_ZIP_MAGIC . 'refresh-content');
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->hashcatType()->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );
    $this->registerDatabaseObject(Factory::getCrackerBinaryFactory(), $binary);

    CrackerUtils::refreshLocalCopy($binary->getId(), [], null);

    $this->assertSame(1, $this->pendingScanJobCount($binary->getId()));
    $this->cleanupScanJobs($binary->getId());
    unlink(CrackerUtils::getCrackersPath() . $binary->getId() . '_' . $this->hashcatType()->getTypeName() . '-' . $binary->getVersion() . '.7z');
  }

  // Verifies that deleteBinary() throws HTException when there are tasks using the binary.
  public function testDeleteBinaryThrowsExceptionWhenTaskUsingBinary(): void {
    $this->createDatabaseObjectsTaskTaskWrapperAndHashlist();

    $this->expectException(HTException::class);
    $this->expectExceptionMessage('There are tasks which use this binary!');
    CrackerUtils::deleteBinary($this->binary->getId());
  }

  // Verifies that deleteBinaryType() throws HTException when there are pretasks using this cracker type.
  public function testDeleteBinaryTypeThrowsExceptionWhenPretasksUseType(): void {
    $pretask = $this->createDatabaseObject(
      Factory::getPretaskFactory(),
      new Pretask(null, 'test-pretask', 'test-cmd', 0, 0, 'white', 0, 0, 0, 0, 0, 0, $this->type->getId())
    );

    $this->expectException(HTException::class);
    $this->expectExceptionMessage('There are pretasks which use this cracker type!');
    CrackerUtils::deleteBinaryType($this->type->getId());
  }

  // Verifies that deleteBinaryType() throws HTException when there are tasks using binaries of this type.
  public function testDeleteBinaryTypeThrowsExceptionWhenTasksUseBinariesOfType(): void {
    $this->createDatabaseObjectsTaskTaskWrapperAndHashlist();

    $this->expectException(HTException::class);
    $this->expectExceptionMessage('There are tasks which use binaries of this cracker!');
    CrackerUtils::deleteBinaryType($this->type->getId());
  }

  // Verifies that updateBinary() throws HTException when any of the required
  // fields (version, name, url) are empty.
  #[TestWith(['', 'test', 'http://example.com'])]
  #[TestWith(['1.0', '', 'http://example.com'])]
  #[TestWith(['1.0', 'test', ''])]
  public function testUpdateBinaryEmptyFieldsThrowsHTException(string $version, string $name, string $url): void {
    $this->expectException(HTException::class);
    $this->expectExceptionMessage('Please provide all information!');
    CrackerUtils::updateBinary($version, $name, $url, $this->binary->getId());
  }

  //create additional database objects for unit tests like Task, Task Wrapper and Hashlist
  private function createDatabaseObjectsTaskTaskWrapperAndHashlist() {
    // Setup dependency chain for the Task: HashType -> Hashlist -> TaskWrapper -> Task
    $hashtype = $this->createHashType();

    $hashlist = $this->createDatabaseObject(
      Factory::getHashlistFactory(),
      new Hashlist(null, 'test-hashlist', 0, $hashtype->getId(), 0, '', 0, 0, 0, 0, 1, 'notes', 0, 0, 0)
    );

    $wrapper = $this->createDatabaseObject(
      Factory::getTaskWrapperFactory(),
      new TaskWrapper(null, 0, 0, 0, $hashlist->getId(), 1, 'test-wrapper', 0, 0)
    );

    // Create a task that uses the binary
    $task = $this->createDatabaseObject(
      Factory::getTaskFactory(),
      new Task(
        null,
        'test-task',
        'test-cmd',
        0,
        0,
        0,
        0,
        0,
        0,
        'white',
        0,
        0,
        0,
        0,
        $this->binary->getId(),
        $this->type->getId(),
        $wrapper->getId(),
        0,
        'notes',
        0,
        0,
        0,
        0,
        'cmd'
      )
    );
  }

  // Verifies that changeAccessGroup() throws HttpError when the access group does not exist.
  public function testChangeAccessGroupInvalidGroupIdThrowsHttpError(): void {
    $user = $this->createUser('change-group-invalid-user');
    try {
      CrackerUtils::changeAccessGroup($this->binary->getId(), 999999, $user);
      $this->fail('Expected HttpError for an invalid access group ID');
    }
    catch (HttpError $e) {
      $this->assertStringContainsString('Invalid access group selected!', $e->getMessage());
    }
  }

// Verifies that changeAccessGroup() doesn't change access group when access group from binary and access group from user are equal
  public function testChangeAccessGroupBinaryAndUserAccessGroupAreEqual(): void {
    $group = $this->createAccessGroup('ag-change-group-are-equal');
    $groupId = $group->getId();
    $user = $this->createUser('change-group-are-equal');
    $this->createDatabaseObject(Factory::getAccessGroupUserFactory(), new AccessGroupUser(null, $groupId, $user->getId()));

    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', 'http://example.com/hc.7z', 'testcracker', null, $group->getId())
    );

    CrackerUtils::changeAccessGroup($binary->getId(), $groupId, $user);

    $reloaded = Factory::getCrackerBinaryFactory()->get($binary->getId());
    $this->assertEquals($groupId, $reloaded->getAccessGroupId());
    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that checkCrackerBinary() wraps HttpError from storeLocalCopy into HTException.
  public function testCheckCrackerBinaryStoreLocalCopyFailureThrowsHTException(): void {
    $url = 'http://127.0.0.1:1/nonexistent.7z';
    $binary = $this->createDatabaseObject(
      Factory::getCrackerBinaryFactory(),
      new CrackerBinary(null, $this->type->getId(), '1.0.0', $url, 'testcracker', null, 1)
    );

    $this->expectException(HTException::class);
    CrackerUtils::checkCrackerBinary($binary->getId());

    CrackerUtils::deleteBinary($binary->getId());
  }

  // Verifies that addHashtypeToBinary() throws HttpConflict when a race condition occurs:
  // the record is created by another process between the check and the save.
  #[TestWith(['Unique constraint violation', '23000', HttpConflict::class, 'The hashtype is already associated with this cracker binary!'])]
  #[TestWith(['String data, right truncated', '22001', PDOException::class, 'String data, right truncated'])]
  public function testAddHashtypeToBinaryRaceConditionThrowsHttpConflict(string $pdoExceptionMsg, string $pdoExceptionCode, string $exception, string $exceptionMessage): void {
    $hashtype = $this->createHashType();
    $binary = $this->binary;

    // Set SQLSTATE via reflection since PDOException::__construct() only accepts int for $code
    $pdoException = new PDOException($pdoExceptionMsg);
    $codeProperty = new ReflectionProperty(PDOException::class, 'code');
    $codeProperty->setValue($pdoException, $pdoExceptionCode);

    // Stub the factory to simulate a race condition
    $crackerBinaryHashtypeFactory = $this->createStub(CrackerBinaryHashtypeFactory::class);
    $crackerBinaryHashtypeFactory->method('filter')->willReturn(null); // Simulate: no existing record found
    $crackerBinaryHashtypeFactory->method('save')->willThrowException($pdoException);

    // Inject the stub factory into the factory class using reflection
    $property = new ReflectionProperty(Factory::class, 'crackerBinaryHashtypeFactory');
    $originalFactory = $property->getValue();
    $property->setValue(null, $crackerBinaryHashtypeFactory);

    try {
      $this->expectException($exception);
      $this->expectExceptionMessage($exceptionMessage);
      CrackerUtils::addHashtypeToBinary($binary->getId(), $hashtype->getId());
    }
    finally {
      // Restore the original factory
      $property->setValue(null, $originalFactory);
    }
  }
}
