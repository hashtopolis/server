<?php

namespace Hashtopolis\inc\utils;

enum StreamWrapper: string
{
  case Gzip = 'compress.zlib://';
  case Xz = 'compress.lzma://';
  case Zstd = 'compress.zstd://';
}

