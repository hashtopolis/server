<?php

namespace Hashtopolis\inc\defines;

class UResponseAgent extends UResponse {
  public const VOUCHER  = "voucher";
  public const VOUCHERS = "vouchers";

  public const BINARIES          = "binaries";
  public const BINARIES_NAME     = "name";
  public const BINARIES_URL      = "url";
  public const BINARIES_VERSION  = "version";
  public const BINARIES_OS       = "os";
  public const BINARIES_FILENAME = "filename";
  public const AGENT_URL         = "apiUrl";

  public const AGENTS         = "agents";
  public const AGENTS_ID      = "agentId";
  public const AGENTS_NAME    = "name";
  public const AGENTS_DEVICES = "devices";

  public const AGENT_NAME            = "name";
  public const AGENT_DEVICES         = "devices";
  public const AGENT_OWNER           = "owner";
  public const AGENT_OWNER_ID        = "userId";
  public const AGENT_OWNER_NAME      = "username";
  public const AGENT_CPU_ONLY        = "isCpuOnly";
  public const AGENT_TRUSTED         = "isTrusted";
  public const AGENT_ACTIVE          = "isActive";
  public const AGENT_TOKEN           = "token";
  public const AGENT_PARAMS          = "extraParameters";
  public const AGENT_ERRORS          = "errorFlag";
  public const AGENT_ACTIVITY        = "lastActivity";
  public const AGENT_ACTIVITY_ACTION = "action";
  public const AGENT_ACTIVITY_TIME   = "time";
  public const AGENT_ACTIVITY_IP     = "ip";
}
