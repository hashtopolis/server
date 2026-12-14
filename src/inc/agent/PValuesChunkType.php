<?php

namespace Hashtopolis\inc\agent;

class PValuesChunkType extends PValues {
  public const KEYSPACE_REQUIRED  = "keyspace_required";
  public const BENCHMARK_REQUIRED = "benchmark";
  public const FULLY_DISPATCHED   = "fully_dispatched";
  public const CRACKER_UPDATE     = "cracker_update";
  public const HEALTH_CHECK       = "health_check";
  public const OK                 = "OK";
}
