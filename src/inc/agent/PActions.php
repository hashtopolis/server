<?php

namespace Hashtopolis\inc\agent;

class PActions {
  public const REGISTER                  = "register";
  public const LOGIN                     = "login";
  public const UPDATE_CLIENT_INFORMATION = "updateInformation";
  public const CHECK_CLIENT_VERSION      = "checkClientVersion";
  public const DOWNLOAD_BINARY           = "downloadBinary";
  public const CLIENT_ERROR              = "clientError";
  public const GET_FILE                  = "getFile";
  public const GET_HASHLIST              = "getHashlist";
  public const GET_TASK                  = "getTask";
  public const GET_CHUNK                 = "getChunk";
  public const SEND_KEYSPACE             = "sendKeyspace";
  public const SEND_BENCHMARK            = "sendBenchmark";
  public const SEND_PROGRESS             = "sendProgress";
  public const TEST_CONNECTION           = "testConnection";
  public const GET_FILE_STATUS           = "getFileStatus";
  public const GET_HEALTH_CHECK          = "getHealthCheck";
  public const SEND_HEALTH_CHECK         = "sendHealthCheck";
  public const GET_FOUND                 = "getFound";
  public const DEREGISTER                = "deregister";
}
