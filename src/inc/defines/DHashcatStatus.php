<?php

namespace Hashtopolis\inc\defines;

// hashcat status values, kept in sync with hashcat's status_rc_t enum
// (include/types.h in the hashcat repository). The values 12 and 15 are
// unused by hashcat and therefore intentionally missing here as well.
class DHashcatStatus {
  public const INIT               = 0;
  public const AUTOTUNE           = 1;
  public const SELFTEST           = 2;
  public const RUNNING            = 3;
  public const PAUSED             = 4;
  public const EXHAUSTED          = 5;
  public const CRACKED            = 6;
  public const ABORTED            = 7;
  public const QUIT               = 8;
  public const BYPASS             = 9;
  public const ABORTED_CHECKPOINT = 10;
  public const ABORTED_RUNTIME    = 11;
  public const ERROR              = 13;
  public const ABORTED_FINISH     = 14;
  public const AUTODETECT         = 16;

  // States telling that a chunk was stopped before it was completed normally.
  public const ABORTED_STATES = [
      DHashcatStatus::ABORTED,
      DHashcatStatus::QUIT,
      DHashcatStatus::BYPASS,
      DHashcatStatus::ABORTED_CHECKPOINT,
      DHashcatStatus::ABORTED_RUNTIME,
      DHashcatStatus::ERROR,
      DHashcatStatus::ABORTED_FINISH,
  ];
}
