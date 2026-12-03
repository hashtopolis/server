-- The web-ui created the hashcat cracker binary type as 'Hashcat' instead of
-- 'hashcat' (hashtopolis/web-ui#881), so its binaries were not recognized as
-- hashcat binaries. The unique key on typeName uses a case-insensitive
-- collation, so at most one spelling can exist and it just has to be renamed.
UPDATE CrackerBinaryType SET typeName = 'hashcat' WHERE LOWER(typeName) = 'hashcat';
