-- hashcat 8.1.0 introduced 59 new hash-modes which are not part of the seed
-- list of the initial migration. Fresh installs get them from hashtypes.json
-- during the setup, this migration provides them for upgraded installs, so
-- the state does not depend on the scan of the binary completing. The scan
-- creates missing hashtypes as well, the NOT EXISTS keeps this idempotent for
-- installs where the scan already added them.
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 2200, 'EncFS (AES)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 2200);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 2300, 'OpenSSL enc (AES-CBC, EVP_BytesToKey)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 2300);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 14300, '3DES (2 key, PT = $salt, key = $pass)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 14300);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 15800, 'xchain-crypto Keystore (THORChain, THORSwap)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 15800);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 17060, 'GPG (AES-256 (SHA-1($pass)), Symmetric, MDC)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 17060);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 17070, 'GPG (AES-256 (SHA-256($pass)), Symmetric, MDC)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 17070);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 17080, 'GPG (AES-256 (SHA-512($pass)), Symmetric, MDC)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 17080);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 17240, 'PKZIP (Streaming)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 17240);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 29514, 'LUKS v1 SHA-1 + Blowfish', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 29514);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 29524, 'LUKS v1 SHA-256 + Blowfish', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 29524);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 29534, 'LUKS v1 SHA-512 + Blowfish', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 29534);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 29544, 'LUKS v1 RIPEMD-160 + Blowfish', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 29544);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 30800, 'TronLink Wallet (PBKDF2-HMAC-SHA512, AES-256-CTR)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 30800);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 32501, 'Dogechain.info Wallet (AES-GCM)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 32501);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 34900, 'Dashlane (legacy, local master password)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 34900);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 35900, 'Hashids (salt search)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 35900);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 36001, 'BIP39 Seed Recovery (ASCII, P2SH/P2PKH/P2WPKH)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 36001);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 36700, 'Cardano Daedalus Wallet (Byron era, spending password)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 36700);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37200, 'gocryptfs', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37200);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37230, 'Copay Wallet Backup (sjcl, AES-CCM)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37230);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37231, 'BitGo Wallet Key (sjcl, AES-CCM)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37231);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37232, 'Block.io Wallet Key (Secret PIN)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37232);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37240, 'MetaMask Wallet (short hash, 32 byte vault)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37240);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37800, 'PuTTY Private Key (PPK) v2, AES-256-CBC', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37800);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37801, 'PuTTY Private Key (PPK) v3, Argon2 + AES-256-CBC', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37801);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37900, 'BestCrypt Container (.jbc), SHA-256 + AES-CBC', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37900);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37901, 'BestCrypt Container (.jbc), SHA-256 + AES-XTS', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37901);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37902, 'BestCrypt Container (.jbc), SHA-512', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37902);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 37903, 'BestCrypt Container (.jbc), Whirlpool-512', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 37903);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 38100, 'IKE-PSK SHA256', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 38100);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 38301, 'Apple DMG (encrcdsa v2, PBKDF2-HMAC-SHA1 + 3DES key)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 38301);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 38302, 'Apple DMG (cdsaencr v1, PBKDF2-HMAC-SHA1 + 3DES key wrap)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 38302);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39000, 'Kerberos 5, etype 3, AS-REQ Pre-Auth', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39000);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39100, 'Kerberos 5, etype 1, TGS-REP', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39100);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39200, 'Kerberos 5, etype 1, AS-REP', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39200);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39300, 'Kerberos 5, etype 1, AS-REQ Pre-Auth', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39300);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39400, 'Kerberos 5, etype 23, AS-REQ Pre-Auth (NT)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39400);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39500, 'xxHash64', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39500);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 39600, 'xxHash32', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 39600);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 40008, 'Oracle o5logon (AUTH_SESSKEY padding check)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 40008);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 40176, 'Tiger-192,4', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 40176);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44000, 'Android FDE >= 4.4 (scrypt)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44000);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44100, 'Android FDE >= 5.0 (scrypt, keymaster RSA)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44100);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44200, 'Sollet Wallet (PBKDF2-SHA256, XSalsa20)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44200);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44300, 'Bitcoin BIP38 Private Key (no EC multiply)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44300);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44400, 'Jenkins lookup8', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44400);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44500, 'Tezos Presale Wallet (PBKDF2-SHA512, ed25519)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44500);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 44800, 'bcrypt file encryption (.bfe)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 44800);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 45500, 'Monero Wallet', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 45500);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 45600, 'SubWallet / polkadot-js keyring (scrypt + XSalsa20-Poly1305)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 45600);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 45700, 'Jaxx Liberty Wallet (PBKDF2-SHA256 5000, AES-256-GCM)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 45700);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 45800, 'Brave Wallet (PBKDF2-HMAC-SHA256, AES-256-GCM-SIV)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 45800);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 45900, 'Sparrow Wallet (SPRW1, Argon2id 256MiB + XTS-AES-128)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 45900);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 46000, 'Phantom Wallet (scrypt + XSalsa20-Poly1305)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 46000);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 46001, 'Phantom Wallet (PBKDF2-HMAC-SHA256 + XSalsa20-Poly1305)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 46001);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 46002, 'Lace Wallet (SBV1, Argon2id + ChaCha20-Poly1305)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 46002);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 46003, 'Cardano EMIP-003 Wallet (PBKDF2-HMAC-SHA512, ChaCha20-Poly1305)', 0, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 46003);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 47000, 'OSDP Secure Channel (SCBK)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 47000);
INSERT INTO `HashType` (`hashTypeId`, `description`, `isSalted`, `isSlowHash`)
SELECT 47001, 'OSDP Secure Channel (MK)', 0, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `HashType` WHERE `hashTypeId` = 47001);
