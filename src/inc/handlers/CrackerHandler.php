<?php

namespace Hashtopolis\inc\handlers;

use Hashtopolis\inc\utils\AccessControl;
use Hashtopolis\inc\utils\AccessUtils;
use Hashtopolis\inc\utils\CrackerUtils;
use Throwable;
use Hashtopolis\inc\defines\DCrackerBinaryAction;
use Hashtopolis\inc\UI;

class CrackerHandler implements Handler {
  public function __construct($hashcatId = null) {
    //nothing
  }

  public function handle($action): void {
    try {
      switch ($action) {
        case DCrackerBinaryAction::DELETE_BINARY_TYPE:
          AccessControl::getInstance()->checkPermission(DCrackerBinaryAction::DELETE_BINARY_TYPE_PERM);
          CrackerUtils::deleteBinaryType($_POST['binaryTypeId']);
          header("Location: crackers.php");
            die();
        case DCrackerBinaryAction::DELETE_BINARY:
          AccessControl::getInstance()->checkPermission(DCrackerBinaryAction::DELETE_BINARY_PERM);
          CrackerUtils::deleteBinary($_POST['binaryId']);
            break;
        case DCrackerBinaryAction::CREATE_BINARY_TYPE:
          AccessControl::getInstance()->checkPermission(DCrackerBinaryAction::CREATE_BINARY_TYPE_PERM);
          CrackerUtils::createBinaryType($_POST['name']);
          header("Location: crackers.php");
            die();
        case DCrackerBinaryAction::CREATE_BINARY:
          AccessControl::getInstance()->checkPermission(DCrackerBinaryAction::CREATE_BINARY_PERM);
          $binary = CrackerUtils::createBinary($_POST['version'], $_POST['name'], $_POST['url'], $_POST['binaryTypeId'], AccessUtils::getOrCreateDefaultAccessGroup()->getId(), AccessControl::getInstance()->getUser());
          header("Location: crackers.php?id=" . $binary->getCrackerBinaryTypeId());
            die();
        case DCrackerBinaryAction::EDIT_BINARY:
          AccessControl::getInstance()->checkPermission(DCrackerBinaryAction::EDIT_BINARY_PERM);
          $binaryType = CrackerUtils::updateBinary($_POST['version'], $_POST['name'], $_POST['url'], $_POST['binaryId'], AccessControl::getInstance()->getUser());
          header("Location: crackers.php?id=" . $binaryType->getId());
            die();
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
