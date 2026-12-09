<?php

namespace Hashtopolis\inc\defines;

class DHealthCheckAction {
  public const CREATE      = "create";
  public const CREATE_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const RESET_AGENT      = "resetAgent";
  public const RESET_AGENT_PERM = DAccessControl::SERVER_CONFIG_ACCESS;

  public const DELETE_HEALTH_CHECK      = "deleteHealthCheck";
  public const DELETE_HEALTH_CHECK_PERM = DAccessControl::SERVER_CONFIG_ACCESS;
}
