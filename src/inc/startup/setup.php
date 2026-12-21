<?php

/**
 * This file should only be called by docker-entrypoint.sh so that it's only executed on the docker startup
 **/

use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\_sqlx_migrations;
use Hashtopolis\dba\models\AccessGroupUser;
use Hashtopolis\dba\models\RightGroup;
use Hashtopolis\dba\models\StoredValue;
use Hashtopolis\dba\models\User;
use Hashtopolis\dba\OrderFilter;
use Hashtopolis\dba\QueryFilter;
use Hashtopolis\inc\defines\DDirectories;
use Hashtopolis\inc\StartupConfig;
use Hashtopolis\inc\Util;
use Hashtopolis\inc\utils\AccessUtils;
use Hashtopolis\inc\utils\CrackerUtils;
use Hashtopolis\inc\utils\MigrationUtils;
use Hashtopolis\inc\utils\RefreshTokenUtils;

session_start();

require_once(dirname(__FILE__) . "/include.php");

// create directories if not exists and ensure they are writeable
foreach (StartupConfig::getInstance()->getDirectories() as $name => $path) {
  if (!file_exists($path)) {
    if (mkdir($path) === false) {
      echo "Unable to create directory '$path'!\n";
      exit(-1);
    }
  }
  else if (!is_writable($path)) {
    echo "Directory '$path' is not writable!\n";
    exit(-1);
  }
}

// check if the system is set up and installed
if (Factory::getUserFactory()->getDB() === null) {
  //connection not valid
  echo "Database connection failed!\n";
  exit(-1);
}
$initialSetup = false;
try {
  Factory::getAgentFactory()->filter([], true);
}
catch (PDOException $e) {
  // initial setup, run only on the very first time
  // the boolean is stored to later when the database is migrated, some initial queries can be done
  $initialSetup = true;
}

// this only needs to be present for the very first upgrade from non-migration to migrations to make sure the last updates are executed before migration
if (!$initialSetup && StartupConfig::getInstance()->getDatabaseType() == "mysql" && !Util::databaseTableExists("_sqlx_migrations")) {
  include(dirname(__FILE__) . "/../../install/updates/update.php");
}

/*
 * Here we would have to check what current migrations branch the setup is on (if it's not $initialSetup):
 * - check the oldest entry to identify which generation we are on
 * - check the newest entry to see if still a migration on the current generation is needed
 * - after that, we fake in the entry of the newer generation, run migration on this new generation
 * - if needed (because there are more generations available), run the previous step again
 */

/* The migrations normally run on every startup. HASHTOPOLIS_MIGRATIONS_ENABLE=0 hands them to the
 * developer instead: a branch switch or hand-written SQL can leave sqlx unable to continue applying
 * its history, and as a failing migration aborts this script, that otherwise takes the whole
 * container down with it. It is a development convenience and nothing a deployment configures, so it
 * is read straight from the environment here rather than through StartupConfig. A database which has
 * no schema yet is migrated regardless of the setting, as the initial setup below writes to tables
 * only the migrations create.
 */
$runMigrations = $initialSetup || getenv('HASHTOPOLIS_MIGRATIONS_ENABLE') !== "0";
if (!$runMigrations) {
  echo "Database migrations are disabled (HASHTOPOLIS_MIGRATIONS_ENABLE=0), skipping...\n";
}

if (!$initialSetup && $runMigrations) {
  // retrieve the oldest migration
  $oF = new OrderFilter(_sqlx_migrations::VERSION, "ASC");
  $firstEntry = Factory::getSqlxMigrationsFactory()->filter([Factory::ORDER => $oF], true);

  if ($firstEntry == null) {
    echo "Unable to identify migrations position!\n";
    exit(-1);
  }

  // identify the generation we are on
  $allGenerations = MigrationUtils::getAllGenerations(StartupConfig::getInstance()->getDatabaseType());
  $generation = -1;
  foreach ($allGenerations as $gen => $migrations) {
    if (sizeof($migrations) == 0) {
      continue;
    }
    if (explode("_", $migrations[0])[0] == $firstEntry->getId()) {
      $generation = $gen;
      break;
    }
  }

  if ($generation == -1) {
    echo "Could not determine current migrations generation, aborting...\n";
    exit(-1);
  }

  try {
    while ($generation > 0) {
      echo "Upgrading to a new sqlx migrations generation (current $generation)...\n";

      // we are on an older generation branch, we need to migrate
      // make sure we are up-to-date on this generation
      echo "Running migration on current generation to be up-to-date...\n";
      MigrationUtils::runDatabaseMigration($generation);

      // jump to next migration
      $generation--;
      $entry = MigrationUtils::getMigrationStartEntry($generation);
      if ($entry === null) {
        throw new Exception("Failed to retrieve initial migration information for generation $generation!");
      }

      // clear migration table
      echo "Clearing migration table...\n";
      Factory::getSqlxMigrationsFactory()->massDeletion([]);

      // add first entry
      echo "Add initial migration entry...\n";
      Factory::getSqlxMigrationsFactory()->save($entry);
      echo "Generation switch from " . ($generation + 1) . " to $generation completed!\n";
    }
  }
  catch (Exception $e) {
    echo "Failed to run generation upgrade: $e\n";
    exit(-1);
  }
}

// run database migration on current generation to be fully up-to-date
if ($runMigrations) {
  MigrationUtils::runDatabaseMigration();
}

if ($initialSetup === true) {
  // if peppers are not set, generate them and save them
  if (strlen(StartupConfig::getInstance()->getPepper(0)) == 0) {
    $pepper = [
      Util::randomString(32),
      Util::randomString(32),
      Util::randomString(32),
      Util::randomString(32)
    ];

    $json_config_filepath = StartupConfig::getInstance()->getDirectoryConfig() . "/config.json";
    if (file_put_contents($json_config_filepath, json_encode(array('PEPPER' => $pepper))) === false) {
      echo "Cannot write configuration file '$json_config_filepath'!\n";
      exit(-1);
    }
    StartupConfig::reload();
  }

  // save version and build
  $version = new StoredValue("version", explode("+", StartupConfig::getInstance()->getVersion())[0]);
  Factory::getStoredValueFactory()->save($version);
  $build = new StoredValue("build", StartupConfig::getInstance()->getBuild());
  Factory::getStoredValueFactory()->save($build);

  // create default user
  $username = "admin";
  if (getenv('HASHTOPOLIS_ADMIN_USER') !== false) {
    $username = getenv('HASHTOPOLIS_ADMIN_USER');
  }
  $password = "hashtopolis";
  if (getenv('HASHTOPOLIS_ADMIN_PASSWORD') !== false) {
    $password = getenv('HASHTOPOLIS_ADMIN_PASSWORD');
  }
  $email = "htp-admin@localhost.local";

  // load initial json data
  $objects = json_decode(file_get_contents(__DIR__ . "/setup.json"), true);
  $hashtypes = json_decode(file_get_contents(__DIR__ . "/hashtypes.json"), true);

  Factory::getAgentFactory()->getDB()->beginTransaction();

  // insert right group
  Util::checkOrCreateInitialObject(Factory::getRightGroupFactory(), $objects[Factory::getRightGroupFactory()->getModelName()][0]);

  $qF = new QueryFilter(RightGroup::GROUP_NAME, "Administrator", "=");
  $group = Factory::getRightGroupFactory()->filter([Factory::FILTER => $qF]);
  $group = $group[0];
  $newSalt = Util::randomString(20);
  $CIPHER = StartupConfig::getInstance()->getPepper(1) . $password . $newSalt;
  $options = array('cost' => 12);
  $newHash = password_hash($CIPHER, PASSWORD_BCRYPT, $options);

  $user = new User(null, $username, $email, $newHash, $newSalt, 1, 1, 0, time(), RefreshTokenUtils::MIN_LIFETIME_SECONDS, $group->getId());
  $user = Factory::getUserFactory()->save($user);

  // create default access group and associate admin user to it
  $group = AccessUtils::getOrCreateDefaultAccessGroup();
  $groupUser = new AccessGroupUser(null, $group->getId(), $user->getId());
  Factory::getAccessGroupUserFactory()->save($groupUser);

  // insert additional initial data
  $factories = [
    Factory::getConfigSectionFactory(),
    Factory::getConfigFactory(),
    Factory::getApiGroupFactory(),
    Factory::getAgentBinaryFactory(),
    Factory::getCrackerBinaryTypeFactory(),
    Factory::getPreprocessorFactory(),
  ];
  foreach ($factories as $factory) {
    foreach ($objects[$factory->getModelName()] as $object) {
      Util::checkOrCreateInitialObject($factory, $object);
    }
  }
  // Note: The following block is needed/relevant until the next migration generation, then such
  // migrations will not happen anymore.
  //
  // The hashcat binary is already seeded by the initial migration with the version which
  // was current when the migration was created. On fresh setups the entry in setup.json is
  // authoritative, so the seeded entry is updated in place to the values given there.
  $crackerBinaryFactory = Factory::getCrackerBinaryFactory();
  foreach ($objects[$crackerBinaryFactory->getModelName()] as $object) {
    Util::checkOrCreateInitialObject($crackerBinaryFactory, $object, true);
  }
  // insert hashtypes
  foreach ($hashtypes as $hashtype) {
    Util::checkOrCreateInitialObject(Factory::getHashTypeFactory(), $hashtype);
  }

  Factory::getAgentFactory()->getDB()->commit();
}

// check if directories are saved in config
Util::checkDataDirectory(DDirectories::FILES, StartupConfig::getInstance()->getDirectoryFiles());
Util::checkDataDirectory(DDirectories::IMPORT, StartupConfig::getInstance()->getDirectoryImport());
Util::checkDataDirectory(DDirectories::LOG, StartupConfig::getInstance()->getDirectoryLog());
Util::checkDataDirectory(DDirectories::CONFIG, StartupConfig::getInstance()->getDirectoryConfig());
Util::checkDataDirectory(DDirectories::TUS, StartupConfig::getInstance()->getDirectoryTus());
Util::checkDataDirectory(DDirectories::CRACKERS, StartupConfig::getInstance()->getDirectoryCrackers());

// The hashtypes of hashtypes.json which are not present in the initial migration
// were created after the initial seed. Hashcat binaries are queued for a
// scan of their supported hash-modes, which then populates their hashtype
// associations. Binaries of other types start without any association.
// Url-referenced binaries have no archive on the server yet, their local
// copy is downloaded first, so the scan can unpack it. If the download
// fails (e.g. offline installation), the scan is skipped without failing
// the setup: it can be triggered later by checking or patching the binary.
// The scan job itself downloads a missing archive of a url-referenced binary,
// so the scans enqueued by the migration on existing setups work as well.
// Runs after the directory configs are stored, the download needs the
// crackers directory. Only on the initial setup: later boots must not
// re-download the archives and re-scan all binaries.
if ($initialSetup) {
  foreach (Factory::getCrackerBinaryFactory()->filter([]) as $binary) {
    if ($binary->getFilename() === null) {
      try {
        CrackerUtils::storeLocalCopy($binary);
      }
      catch (Exception $e) {
        error_log("Setup: could not fetch the archive of cracker binary " . $binary->getId() . ": " . $e->getMessage());
        continue;
      }
    }
    CrackerUtils::enqueueScan($binary, null);
  }
}
