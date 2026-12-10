<?php

namespace Hashtopolis\inc\notifications;

class HashtopolisNotificationExample extends HashtopolisNotification {
  protected string $receiver;
  public static string $name = "Example";

  public function getTemplateName(): string {
    return "notifications/example";
  }

  public function getObjects(): array {
    return array();
  }

  public function sendMessage($message, $subject = ""): void {
    file_put_contents(dirname(__FILE__) . "/notification.log", "MSG TO " . $this->receiver . ": " . $message . "\n", FILE_APPEND);
  }
}
