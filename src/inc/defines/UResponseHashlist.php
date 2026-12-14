<?php

namespace Hashtopolis\inc\defines;

class UResponseHashlist extends UResponse {
  public const HASHLISTS             = "hashlists";
  public const HASHLISTS_ID          = "hashlistId";
  public const HASHLISTS_NAME        = "name";
  public const HASHLISTS_HASHTYPE_ID = "hashtypeId";
  public const HASHLISTS_FORMAT      = "format";
  public const HASHLISTS_COUNT       = "hashCount";

  public const HASHLIST_ID             = "hashlistId";
  public const HASHLIST_NAME           = "name";
  public const HASHLIST_HASHTYPE_ID    = "hashtypeId";
  public const HASHLIST_FORMAT         = "format";
  public const HASHLIST_COUNT          = "hashCount";
  public const HASHLIST_CRACKED        = "cracked";
  public const HASHLIST_ACCESS_GROUP   = "accessGroupId";
  public const HASHLIST_HEX_SALT       = "isHexSalt";
  public const HASHLIST_SALTED         = "isSalted";
  public const HASHLIST_SECRET         = "isSecret";
  public const HASHLIST_SALT_SEPARATOR = "saltSeparator";
  public const HASHLIST_NOTES          = "hashlistNotes";
  public const HASHLIST_BRAIN          = "useBrain";
  public const HASHLIST_IS_ARCHIVED    = "isArchived";

  public const ZAP_LINES_PROCESSED = "linesProcessed";
  public const ZAP_NEW_CRACKED     = "newCracked";
  public const ZAP_ALREADY_CRACKED = "alreadyCracked";
  public const ZAP_INVALID         = "invalidLines";
  public const ZAP_NOT_FOUND       = "notFound";
  public const ZAP_TIME_REQUIRED   = "processTime";
  public const ZAP_TOO_LONG        = "tooLongPlains";

  public const EXPORT_FILE_ID   = "fileId";
  public const EXPORT_FILE_NAME = "filename";

  public const HASH     = "hash";
  public const PLAIN    = "plain";
  public const CRACKPOS = "crackpos";
  public const CRACKED  = "cracked";
}
