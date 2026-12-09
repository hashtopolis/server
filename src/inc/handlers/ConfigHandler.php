<?php

namespace Hashtopolis\inc\handlers;

use Hashtopolis\inc\utils\AccessControl;
use Hashtopolis\inc\utils\ConfigUtils;
use Throwable;
use Hashtopolis\inc\defines\DConfigAction;
use Hashtopolis\inc\Login;
use Hashtopolis\inc\UI;

class ConfigHandler implements Handler {
  public function __construct($configId = null) {
    //we need nothing to load
  }

  public function handle($action): void {
    try {
      switch ($action) {
        case DConfigAction::UPDATE_CONFIG:
          AccessControl::getInstance()->checkPermission(DConfigAction::UPDATE_CONFIG_PERM);
          ConfigUtils::updateConfig($_POST);
          UI::addMessage(UI::SUCCESS, "Config was updated!");
            break;
        case DConfigAction::REBUILD_CACHE:
          AccessControl::getInstance()->checkPermission(DConfigAction::REBUILD_CACHE_PERM);
          $ret = ConfigUtils::rebuildCache();
          UI::addMessage(UI::SUCCESS, "Updated all chunks and hashlists. Corrected " . $ret[0] . " chunks and " . $ret[1] . " hashlists.");
            break;
        case DConfigAction::RESCAN_FILES:
          AccessControl::getInstance()->checkPermission(DConfigAction::RESCAN_FILES_PERM);
          ConfigUtils::scanFiles();
          UI::addMessage(UI::SUCCESS, "File scan was successfull, no actions required!");
            break;
        case DConfigAction::CLEAR_ALL:
          AccessControl::getInstance()->checkPermission(DConfigAction::CLEAR_ALL_PERM);
          ConfigUtils::clearAll(Login::getInstance()->getUser());
            break;
        default:
          UI::addMessage(UI::ERROR, "Invalid action!");
            break;
      }
    }
    catch (Throwable $e) {
      UI::addMessage(UI::ERROR, $e->getMessage());
    }
  }
}
