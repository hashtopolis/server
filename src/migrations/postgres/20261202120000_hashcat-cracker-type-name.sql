-- The web-ui created the hashcat cracker binary type as 'Hashcat' instead of
-- 'hashcat' (hashtopolis/web-ui#881), so its binaries were not recognized as
-- hashcat binaries. The unique constraint on typename is case-sensitive, so a
-- misspelled type can exist next to the correct one. All spellings are merged
-- into one type: the correctly spelled one if it exists, otherwise the oldest.
-- Everything referencing the other spellings is moved over to it before they
-- are deleted, and the remaining type is renamed to 'hashcat'.
-- Binaries of a misspelled type were never scanned for their supported
-- hash-modes, a scan is queued for each of them which has none pending yet.
-- This has to run before the merge, which moves them to the 'hashcat' type.
INSERT INTO backgroundjob (jobtype, payload, status, userid, createdat)
  SELECT 'scan_cracker',
         json_build_object('crackerBinaryId', b.crackerbinaryid),
         0, NULL, extract(epoch from now())
  FROM crackerbinary b
  JOIN crackerbinarytype t ON b.crackerbinarytypeid = t.crackerbinarytypeid
  WHERE LOWER(t.typename) = 'hashcat' AND t.typename <> 'hashcat'
    AND NOT EXISTS (
      SELECT 1 FROM backgroundjob j
      WHERE j.jobtype = 'scan_cracker' AND j.status = 0
        AND (j.payload ->> 'crackerBinaryId')::int = b.crackerbinaryid
    );

CREATE TEMPORARY TABLE hashcat_type_merge AS
SELECT t.crackerbinarytypeid AS oldid,
       (SELECT c.crackerbinarytypeid
        FROM crackerbinarytype c
        WHERE LOWER(c.typename) = 'hashcat'
        ORDER BY (c.typename = 'hashcat') DESC, c.crackerbinarytypeid
        LIMIT 1) AS newid
FROM crackerbinarytype t
WHERE LOWER(t.typename) = 'hashcat';

DELETE FROM hashcat_type_merge WHERE oldid = newid;

UPDATE crackerbinary SET crackerbinarytypeid = m.newid
FROM hashcat_type_merge m WHERE crackerbinary.crackerbinarytypeid = m.oldid;

UPDATE task SET crackerbinarytypeid = m.newid
FROM hashcat_type_merge m WHERE task.crackerbinarytypeid = m.oldid;

UPDATE pretask SET crackerbinarytypeid = m.newid
FROM hashcat_type_merge m WHERE pretask.crackerbinarytypeid = m.oldid;

UPDATE supertask SET crackerbinarytypeid = m.newid
FROM hashcat_type_merge m WHERE supertask.crackerbinarytypeid = m.oldid;

DELETE FROM crackerbinarytype WHERE crackerbinarytypeid IN (SELECT oldid FROM hashcat_type_merge);

UPDATE crackerbinarytype SET typename = 'hashcat' WHERE LOWER(typename) = 'hashcat';

DROP TABLE hashcat_type_merge;
