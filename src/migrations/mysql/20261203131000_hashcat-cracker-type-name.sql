-- The web-ui created the hashcat cracker binary type as 'Hashcat' instead of
-- 'hashcat' (hashtopolis/web-ui#881), so its binaries were not recognized as
-- hashcat binaries. The unique key on typeName uses a case-insensitive
-- collation, so at most one spelling can exist and it just has to be renamed.

-- Binaries of a misspelled type were never scanned for their supported
-- hash-modes, a scan is queued for each of them which has none pending yet.
-- The misspelled type is told apart by a binary comparison, so this has to
-- run before the rename.
INSERT INTO `BackgroundJob` (`jobType`, `payload`, `status`, `userId`, `createdAt`)
  SELECT 'scan_cracker',
         JSON_OBJECT('crackerBinaryId', b.`crackerBinaryId`),
         0, NULL, UNIX_TIMESTAMP()
  FROM `CrackerBinary` b
  JOIN `CrackerBinaryType` t ON b.`crackerBinaryTypeId` = t.`crackerBinaryTypeId`
  WHERE LOWER(t.`typeName`) = 'hashcat' AND CAST(t.`typeName` AS BINARY) <> 'hashcat'
    AND NOT EXISTS (
      SELECT 1 FROM `BackgroundJob` j
      WHERE j.`jobType` = 'scan_cracker' AND j.`status` = 0
        AND JSON_EXTRACT(j.`payload`, '$.crackerBinaryId') = b.`crackerBinaryId`
    );

UPDATE CrackerBinaryType SET typeName = 'hashcat' WHERE LOWER(typeName) = 'hashcat';
