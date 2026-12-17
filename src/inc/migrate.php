<?php

/**
 * Runs the database migrations on demand, for setups which have switched off running them at startup
 * with HASHTOPOLIS_MIGRATIONS_ENABLE=0. It takes the database connection from the same environment
 * the server itself reads, so the sqlx invocation does not have to be assembled by hand:
 *
 *   php -f /var/www/html/src/inc/migrate.php
 *
 * An older migrations generation can be named as the single argument, which only makes sense while
 * moving a database onto the current generation:
 *
 *   php -f /var/www/html/src/inc/migrate.php -- 1
 **/

use Hashtopolis\inc\utils\MigrationUtils;
use Hashtopolis\inc\StartupConfig;

require_once(__DIR__ . "/../../vendor/autoload.php");
require_once(__DIR__ . "/startup/include.php");

// the script changes the database, there is no reason for it to be reachable over HTTP
if (PHP_SAPI !== "cli") {
  http_response_code(404);
  exit(-1);
}

/* $argv only exists when register_argc_argv is on, which is not something this script can rely on,
   so the arguments are read from $_SERVER, where the CLI SAPI always puts them. */
$arguments = [];
if (isset($_SERVER['argv']) && is_array($_SERVER['argv'])) {
  foreach (array_slice($_SERVER['argv'], 1) as $argument) {
    $arguments[] = strval($argument);
  }
}

$generation = 0;
if (count($arguments) > 1) {
  echo "Usage: php -f " . basename(__FILE__) . " [-- <generation>]\n";
  exit(-1);
}
if (count($arguments) === 1) {
  if (filter_var($arguments[0], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
    echo "The generation must be a non-negative number, '" . $arguments[0] . "' given.\n";
    exit(-1);
  }
  $generation = intval($arguments[0]);
}

echo "Running migrations on generation $generation for the " . StartupConfig::getInstance()->getDatabaseType() . " database '" . StartupConfig::getInstance()->getDatabaseDB() . "'...\n";

// on a failure this reports the sqlx output and exits non-zero by itself
MigrationUtils::runDatabaseMigration($generation);

echo "Migrations completed.\n";
