<?php

use Hashtopolis\inc\defines\DAgentIgnoreErrors;
use Hashtopolis\inc\defines\DAgentStatsType;
use Hashtopolis\inc\defines\DBackgroundJobStatus;
use Hashtopolis\inc\defines\DFileDownloadStatus;
use Hashtopolis\inc\defines\DFileType;
use Hashtopolis\inc\defines\DHashcatStatus;
use Hashtopolis\inc\defines\DHashlistFormat;
use Hashtopolis\inc\defines\DHealthCheckAgentStatus;
use Hashtopolis\inc\defines\DHealthCheckMode;
use Hashtopolis\inc\defines\DHealthCheckStatus;
use Hashtopolis\inc\defines\DHealthCheckType;
use Hashtopolis\inc\defines\DLogEntry;
use Hashtopolis\inc\defines\DLogEntryIssuer;
use Hashtopolis\inc\defines\DNotificationType;
use Hashtopolis\inc\defines\DOperatingSystem;
use Hashtopolis\inc\defines\DTaskTypes;
use Hashtopolis\inc\defines\UQueryHashlist;

$CONF = array();

require_once(dirname(__FILE__) . "/../../inc/defines/DAgentIgnoreErrors.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DAgentStatsType.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DBackgroundJobStatus.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DFileDownloadStatus.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DFileType.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHashcatStatus.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHashlistFormat.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHealthCheckAgentStatus.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHealthCheckMode.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHealthCheckStatus.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DHealthCheckType.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DLogEntry.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DLogEntryIssuer.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DNotificationType.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DOperatingSystem.php");
require_once(dirname(__FILE__) . "/../../inc/defines/DTaskTypes.php");
require_once(dirname(__FILE__) . "/../../inc/defines/UQuery.php");
require_once(dirname(__FILE__) . "/../../inc/defines/UQueryHashlist.php");

//
// Field choice declarations
//
$FieldIgnoreErrorsChoices = [
  ['key' => DAgentIgnoreErrors::NO, 'label' => 'Deactivate agent on error'],
  ['key' => DAgentIgnoreErrors::IGNORE_SAVE, 'label' => 'Keep agent running, but save errors'],
  ['key' => DAgentIgnoreErrors::IGNORE_NOSAVE, 'label' => 'Keep agent running and discard errors'],
];

$FieldTaskTypeChoices = [
  ['key' => DTaskTypes::NORMAL, 'label' => 'TaskType is Task'],
  ['key' => DTaskTypes::SUPERTASK, 'label' => 'TaskType is Supertask'],
];

$FieldHashlistFormatChoices = [
  ['key' => DHashlistFormat::PLAIN, 'label' => 'Hashlist format is PLAIN'],
  ['key' => DHashlistFormat::WPA, 'label' => 'Hashlist format is WPA'],
  ['key' => DHashlistFormat::BINARY, 'label' => 'Hashlist format is BINARY'],
  ['key' => DHashlistFormat::SUPERHASHLIST, 'label' => 'Hashlist is SUPERHASHLIST'],
];

$FieldOperatingSystemChoices = [
  ['key' => DOperatingSystem::LINUX, 'label' => 'Linux'],
  ['key' => DOperatingSystem::WINDOWS, 'label' => 'Windows'],
  ['key' => DOperatingSystem::OSX, 'label' => 'macOS'],
];

$FieldAgentStatTypeChoices = [
  ['key' => DAgentStatsType::GPU_TEMP, 'label' => 'GPU temperature'],
  ['key' => DAgentStatsType::GPU_UTIL, 'label' => 'GPU utilization'],
  ['key' => DAgentStatsType::CPU_UTIL, 'label' => 'CPU utilization'],
];

$FieldHashcatStatusChoices = [
  ['key' => DHashcatStatus::INIT, 'label' => 'Init'],
  ['key' => DHashcatStatus::AUTOTUNE, 'label' => 'Autotune'],
  ['key' => DHashcatStatus::SELFTEST, 'label' => 'Selftest'],
  ['key' => DHashcatStatus::RUNNING, 'label' => 'Running'],
  ['key' => DHashcatStatus::PAUSED, 'label' => 'Paused'],
  ['key' => DHashcatStatus::EXHAUSTED, 'label' => 'Exhausted'],
  ['key' => DHashcatStatus::CRACKED, 'label' => 'Cracked'],
  ['key' => DHashcatStatus::ABORTED, 'label' => 'Aborted'],
  ['key' => DHashcatStatus::QUIT, 'label' => 'Quit'],
  ['key' => DHashcatStatus::BYPASS, 'label' => 'Bypass'],
  ['key' => DHashcatStatus::ABORTED_CHECKPOINT, 'label' => 'Aborted at checkpoint'],
  ['key' => DHashcatStatus::ABORTED_RUNTIME, 'label' => 'Aborted at runtime'],
  ['key' => DHashcatStatus::ERROR, 'label' => 'Error'],
  ['key' => DHashcatStatus::ABORTED_FINISH, 'label' => 'Aborted at finish'],
  ['key' => DHashcatStatus::AUTODETECT, 'label' => 'Autodetect'],
];

$FieldFileTypeChoices = [
  ['key' => DFileType::WORDLIST, 'label' => 'Wordlist'],
  ['key' => DFileType::RULE, 'label' => 'Rule'],
  ['key' => DFileType::OTHER, 'label' => 'Other'],
  ['key' => DFileType::TEMPORARY, 'label' => 'Temporary'],
];

$FieldFileDownloadStatusChoices = [
  ['key' => DFileDownloadStatus::DELETED, 'label' => 'Deleted'],
  ['key' => DFileDownloadStatus::FAILED, 'label' => 'Failed'],
  ['key' => DFileDownloadStatus::PENDING, 'label' => 'Pending'],
  ['key' => DFileDownloadStatus::DONE, 'label' => 'Done'],
];

$FieldHealthCheckStatusChoices = [
  ['key' => DHealthCheckStatus::ABORTED, 'label' => 'Aborted'],
  ['key' => DHealthCheckStatus::PENDING, 'label' => 'Pending'],
  ['key' => DHealthCheckStatus::COMPLETED, 'label' => 'Completed'],
];

$FieldHealthCheckModeChoices = [
  ['key' => DHealthCheckMode::MD5, 'label' => 'MD5'],
  ['key' => DHealthCheckMode::BCRYPT, 'label' => 'Bcrypt'],
];

$FieldHealthCheckTypeChoices = [
  ['key' => DHealthCheckType::BRUTE_FORCE, 'label' => 'Brute-Force'],
];

$FieldHealthCheckAgentStatusChoices = [
  ['key' => DHealthCheckAgentStatus::FAILED, 'label' => 'Failed'],
  ['key' => DHealthCheckAgentStatus::PENDING, 'label' => 'Pending'],
  ['key' => DHealthCheckAgentStatus::COMPLETED, 'label' => 'Completed'],
];

$FieldBackgroundJobStatusChoices = [
  ['key' => DBackgroundJobStatus::FAILED, 'label' => 'Failed'],
  ['key' => DBackgroundJobStatus::PENDING, 'label' => 'Pending'],
  ['key' => DBackgroundJobStatus::RUNNING, 'label' => 'Running'],
  ['key' => DBackgroundJobStatus::DONE, 'label' => 'Done'],
];

$FieldLogEntryIssuerChoices = [
  ['key' => DLogEntryIssuer::API, 'label' => 'API'],
  ['key' => DLogEntryIssuer::USER, 'label' => 'User'],
];

$FieldLogEntryLevelChoices = [
  ['key' => DLogEntry::WARN, 'label' => 'Warning'],
  ['key' => DLogEntry::ERROR, 'label' => 'Error'],
  ['key' => DLogEntry::FATAL, 'label' => 'Fatal error'],
  ['key' => DLogEntry::INFO, 'label' => 'Information'],
];

$FieldNotificationTypeChoices = [
  ['key' => DNotificationType::TASK_COMPLETE, 'label' => 'Task completed'],
  ['key' => DNotificationType::AGENT_ERROR, 'label' => 'Agent error'],
  ['key' => DNotificationType::OWN_AGENT_ERROR, 'label' => 'Own agent error'],
  ['key' => DNotificationType::LOG_ERROR, 'label' => 'Log error'],
  ['key' => DNotificationType::NEW_TASK, 'label' => 'New task'],
  ['key' => DNotificationType::NEW_HASHLIST, 'label' => 'New hashlist'],
  ['key' => DNotificationType::HASHLIST_ALL_CRACKED, 'label' => 'Hashlist all cracked'],
  ['key' => DNotificationType::HASHLIST_CRACKED_HASH, 'label' => 'Hashlist cracked hash'],
  ['key' => DNotificationType::USER_CREATED, 'label' => 'User created'],
  ['key' => DNotificationType::USER_DELETED, 'label' => 'User deleted'],
  ['key' => DNotificationType::USER_LOGIN_FAILED, 'label' => 'User login failed'],
  ['key' => DNotificationType::LOG_WARN, 'label' => 'Log warning'],
  ['key' => DNotificationType::LOG_FATAL, 'label' => 'Log fatal'],
  ['key' => DNotificationType::NEW_AGENT, 'label' => 'New agent'],
  ['key' => DNotificationType::DELETE_TASK, 'label' => 'Delete task'],
  ['key' => DNotificationType::DELETE_HASHLIST, 'label' => 'Delete hashlist'],
  ['key' => DNotificationType::DELETE_AGENT, 'label' => 'Delete agent'],
];

// Type: describes what kind of type the attribute is
// Subtype: in case type is dict, the first level of the dict will also be checked.
// Read_only: determines that the attribute can only be set during creation
// Protected: cannot be set at any point but can be returned. For example 'id'
// Private: cannot be set at any point, and can also not be returned. For example: passwordhash
// Pk: primary key
// Null: means that an attribute is optional.
// Alias: used for setting new names for attributes. This is for the transition between APIv1 and APIv2.
//        Alias determines the name for the attribute as it should be called by APIv2
// Sort_expression: optional SQL expression used instead of the raw column when sorting/paginating on it, '%s' is
//        replaced with the column. Must be supported by all database types.

//
// Entities
//
$CONF['AccessGroup'] = [
  'columns' => [
    ['name' => 'accessGroupId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'groupName', 'read_only' => false, 'type' => 'str(50)'],
  ],
];
$CONF['Agent'] = [
  'columns' => [
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'agentName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'uid', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'os', 'read_only' => false, 'type' => 'int', 'choices' => $FieldOperatingSystemChoices],
    ['name' => 'devices', 'read_only' => true, 'type' => 'str(65535)'],
    ['name' => 'cmdPars', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'ignoreErrors', 'read_only' => false, 'type' => 'int', 'choices' => $FieldIgnoreErrorsChoices],
    ['name' => 'isActive', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isTrusted', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'token', 'read_only' => true, 'type' => 'str(30)'],
    ['name' => 'lastAct', 'read_only' => true, 'type' => 'str(50)', 'protected' => true],
    ['name' => 'lastTime', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'lastIp', 'read_only' => true, 'type' => 'str(50)', 'protected' => true],
    ['name' => 'userId', 'read_only' => false, 'type' => 'int', 'null' => true, 'relation' => 'User'],
    ['name' => 'cpuOnly', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'clientSignature', 'read_only' => true, 'type' => 'str(50)'],
  ],
];
$CONF['AgentBinary'] = [
  'columns' => [
    ['name' => 'agentBinaryId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'binaryType', 'read_only' => false, 'type' => 'str(20)'],
    ['name' => 'version', 'read_only' => false, 'type' => 'str(20)'],
    ['name' => 'operatingSystems', 'read_only' => false, 'type' => 'str(50)'],
    ['name' => 'filename', 'read_only' => false, 'type' => 'str(50)'],
    ['name' => 'updateTrack', 'read_only' => false, 'type' => 'str(20)'],
    ['name' => 'updateAvailable', 'read_only' => true, 'type' => 'str(20)', 'protected' => true],
  ],
];
$CONF['AgentError'] = [
  'columns' => [
    ['name' => 'agentErrorId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent'],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Task'],
    // an agent error is not necessarily tied to a chunk
    ['name' => 'chunkId', 'read_only' => true, 'null' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Chunk'],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'error', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
  ],
];
$CONF['AgentStat'] = [
  'columns' => [
    ['name' => 'agentStatId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'protected' => true, 'type' => 'int', 'relation' => 'Agent'],
    ['name' => 'statType', 'read_only' => true, 'protected' => true, 'type' => 'int', 'choices' => $FieldAgentStatTypeChoices],
    ['name' => 'time', 'read_only' => true, 'protected' => true, 'type' => 'int64'],
    ['name' => 'value', 'read_only' => true, 'protected' => true, 'type' => 'array', 'subtype' => 'int'],
  ],
];
$CONF['AgentZap'] = [
  'columns' => [
    ['name' => 'agentZapId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent'],
    ['name' => 'lastZapId', 'read_only' => true, 'type' => 'int', 'null' => true, 'protected' => true],
  ],
];
$CONF['ApiKey'] = [
  'columns' => [
    ['name' => 'apiKeyId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'startValid', 'read_only' => false, 'type' => 'int64'],
    ['name' => 'endValid', 'read_only' => false, 'type' => 'int64'],
    ['name' => 'accessKey', 'read_only' => true, 'type' => 'str(256)', 'protected' => true],
    ['name' => 'accessCount', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'userId', 'read_only' => false, 'type' => 'int', 'relation' => 'User'],
    ['name' => 'apiGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'ApiGroup'],
  ],
];
$CONF['ApiGroup'] = [
  'columns' => [
    ['name' => 'apiGroupId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'permissions', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'name', 'read_only' => false, 'type' => 'str(100)'],
  ],
];
$CONF['Assignment'] = [
  'permission_alias' => 'AgentAssignment',
  'columns' => [
    ['name' => 'assignmentId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'relation' => 'Task'],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'relation' => 'Agent'],
    ['name' => 'benchmark', 'read_only' => false, 'type' => 'str(50)'],
  ],
];
$CONF['Chunk'] = [
  'columns' => [
    ['name' => 'chunkId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Task'],
    ['name' => 'skip', 'read_only' => true, 'type' => 'uint64', 'protected' => true],
    ['name' => 'length', 'read_only' => true, 'type' => 'uint64', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent', 'null' => true],
    ['name' => 'dispatchTime', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'solveTime', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'checkpoint', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'progress', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'state', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldHashcatStatusChoices],
    ['name' => 'cracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'speed', 'read_only' => true, 'type' => 'int64', 'protected' => true],
  ],
];
$CONF['Config'] = [
  'columns' => [
    ['name' => 'configId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'configSectionId', 'read_only' => true, 'type' => 'int', 'relation' => 'ConfigSection'],
    ['name' => 'item', 'read_only' => false, 'type' => 'str(128)'],
    ['name' => 'value', 'read_only' => false, 'type' => 'str(65535)'],
  ],
];
$CONF['ConfigSection'] = [
  'columns' => [
    ['name' => 'configSectionId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'sectionName', 'read_only' => false, 'type' => 'str(100)'],
  ],
];
$CONF['CrackerBinary'] = [
  'columns' => [
    ['name' => 'crackerBinaryId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'crackerBinaryTypeId', 'read_only' => true, 'type' => 'int', 'relation' => 'CrackerBinaryType'],
    ['name' => 'version', 'read_only' => false, 'type' => 'str(20)'],
    ['name' => 'downloadUrl', 'read_only' => false, 'null' => true, 'type' => 'str(255)'],
    ['name' => 'binaryName', 'read_only' => false, 'type' => 'str(50)'],
    // archive filename of a server-hosted binary; NULL means the binary is downloaded from downloadUrl
    ['name' => 'filename', 'read_only' => true, 'null' => true, 'type' => 'str(100)', 'protected' => true],
    // access group the binary belongs to, required on creation and patchable with
    // membership validation of the current and the new group
    ['name' => 'accessGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'AccessGroup'],
  ],
];
$CONF['CrackerBinaryType'] = [
  'columns' => [
    ['name' => 'crackerBinaryTypeId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'typeName', 'read_only' => false, 'type' => 'str(30)'],
    ['name' => 'isChunkingAvailable', 'read_only' => false, 'null' => true, 'type' => 'bool'],
  ],
];
// n-m association between cracker binaries and hashtypes: a binary only
// supports the hashtypes it is linked to
$CONF['CrackerBinaryHashtype'] = [
  'columns' => [
    ['name' => 'crackerBinaryHashtypeId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'crackerBinaryId', 'read_only' => true, 'type' => 'int', 'relation' => 'CrackerBinary'],
    ['name' => 'hashTypeId', 'read_only' => true, 'type' => 'int', 'relation' => 'HashType'],
  ],
];
$CONF['File'] = [
  'columns' => [
    ['name' => 'fileId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'filename', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'size', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'isSecret', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'fileType', 'read_only' => false, 'type' => 'int', 'choices' => $FieldFileTypeChoices],
    ['name' => 'accessGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'AccessGroup'],
    ['name' => 'lineCount', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'checksum', 'read_only' => true, 'type' => 'str(64)', 'null' => true, 'protected' => true],
  ],
];
$CONF['FileDelete'] = [
  'columns' => [
    ['name' => 'fileDeleteId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'filename', 'read_only' => true, 'type' => 'str(256)', 'protected' => true],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
  ],
];
$CONF['FileDownload'] = [
  'columns' => [
    ['name' => 'fileDownloadId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'fileId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'File'],
    ['name' => 'status', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldFileDownloadStatusChoices],
  ],
];
$CONF['Hash'] = [
  'columns' => [
    ['name' => 'hashId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'relation' => 'Hashlist'],
    // sorting on full, potentially very long hashes fails on MySQL with "Out of sort memory" (see #2481)
    ['name' => 'hash', 'read_only' => false, 'type' => 'str(65535)', 'sort_expression' => 'LEFT(%s, 1024)'],
    ['name' => 'salt', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'plaintext', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'timeCracked', 'read_only' => false, 'type' => 'int64'],
    ['name' => 'chunkId', 'read_only' => false, 'type' => 'int', 'null' => true, 'relation' => 'Chunk'],
    ['name' => 'isCracked', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'crackPos', 'read_only' => false, 'type' => 'int64'],
  ],
];
$CONF['HashBinary'] = [
  'columns' => [
    ['name' => 'hashBinaryId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'relation' => 'Hashlist'],
    ['name' => 'essid', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'hash', 'read_only' => false, 'type' => 'str(4294967295)'],
    ['name' => 'plaintext', 'read_only' => false, 'type' => 'str(1024)'],
    ['name' => 'timeCracked', 'read_only' => false, 'type' => 'int64'],
    ['name' => 'chunkId', 'read_only' => false, 'type' => 'int', 'null' => true, 'relation' => 'Chunk'],
    ['name' => 'isCracked', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'crackPos', 'read_only' => false, 'type' => 'int64'],
  ],
];
$CONF['Hashlist'] = [
  'columns' => [
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashlistName', 'read_only' => false, 'type' => 'str(100)', 'alias' => UQueryHashlist::HASHLIST_NAME],
    ['name' => 'format', 'read_only' => true, 'type' => 'int', 'choices' => $FieldHashlistFormatChoices],
    ['name' => 'hashTypeId', 'read_only' => true, 'type' => 'int', 'relation' => 'HashType'],
    ['name' => 'hashCount', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'saltSeparator', 'read_only' => true, 'type' => 'str(10)', 'null' => true, 'alias' => UQueryHashlist::HASHLIST_SEPARATOR],
    ['name' => 'cracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'isSecret', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'hexSalt', 'read_only' => true, 'type' => 'bool', 'alias' => UQueryHashlist::HASHLIST_HEX_SALTED],
    ['name' => 'isSalted', 'read_only' => true, 'type' => 'bool'],
    ['name' => 'accessGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'AccessGroup'],
    ['name' => 'notes', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'brainId', 'read_only' => true, 'type' => 'bool', 'alias' => UQueryHashlist::HASHLIST_USE_BRAIN],
    ['name' => 'brainFeatures', 'read_only' => true, 'type' => 'int'],
    ['name' => 'isArchived', 'read_only' => false, 'type' => 'bool'],
  ],
];
$CONF['HashType'] = [
  'columns' => [
    ['name' => 'hashTypeId', 'read_only' => true, 'type' => 'int'],
    ['name' => 'description', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'isSalted', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isSlowHash', 'read_only' => false, 'type' => 'bool'],
  ],
];
$CONF['HealthCheck'] = [
  'columns' => [
    ['name' => 'healthCheckId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'status', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldHealthCheckStatusChoices],
    ['name' => 'checkType', 'read_only' => false, 'type' => 'int', 'choices' => $FieldHealthCheckTypeChoices],
    ['name' => 'hashtypeId', 'read_only' => true, 'type' => 'int', 'relation' => 'HashType', 'choices' => $FieldHealthCheckModeChoices],
    ['name' => 'crackerBinaryId', 'read_only' => true, 'type' => 'int', 'relation' => 'CrackerBinary'],
    ['name' => 'expectedCracks', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'attackCmd', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
  ],
];
$CONF['HealthCheckAgent'] = [
  'columns' => [
    ['name' => 'healthCheckAgentId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'healthCheckId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'HealthCheck'],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent'],
    ['name' => 'status', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldHealthCheckAgentStatusChoices],
    ['name' => 'cracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'numGpus', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'start', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'end', 'read_only' => true, 'type' => 'int64', 'protected' => true, 'dba_mapping' => true],
    ['name' => 'errors', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
  ],
];
$CONF['JwtApiKey'] = [
  'columns' => [
    ['name' => 'jwtApiKeyId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'startValid', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'endValid', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'userId', 'read_only' => true, 'null' => true, 'type' => 'int', 'relation' => 'User'],
    ['name' => 'tokenName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'isRevoked', 'read_only' => false, 'type' => 'bool'],
  ],
];
$CONF['LogEntry'] = [
  'columns' => [
    ['name' => 'logEntryId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'issuer', 'read_only' => true, 'type' => 'str(50)', 'protected' => true, 'choices' => $FieldLogEntryIssuerChoices],
    ['name' => 'issuerId', 'read_only' => true, 'type' => 'str(50)', 'protected' => true],
    ['name' => 'level', 'read_only' => true, 'type' => 'str(50)', 'protected' => true, 'choices' => $FieldLogEntryLevelChoices],
    ['name' => 'message', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
  ],
];
$CONF['NotificationSetting'] = [
  'columns' => [
    ['name' => 'notificationSettingId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    // 'action' names the event that triggers the notification, a DNotificationType value
    ['name' => 'action', 'read_only' => false, 'type' => 'str(50)', 'choices' => $FieldNotificationTypeChoices],
    // notifications not tied to a specific object (e.g. agent-wide events) have no objectId
    ['name' => 'objectId', 'read_only' => true, 'null' => true, 'type' => 'int', 'protected' => true],
    // 'notification' names the delivery method, the name of a registered HashtopolisNotification.
    // That set is open - an installation can register notification classes of its own - so the
    // column names no choices and NotificationUtils validates the value against the registry of
    // the running server instead
    ['name' => 'notification', 'read_only' => false, 'type' => 'str(50)'],
    ['name' => 'userId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'User'],
    ['name' => 'receiver', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'isActive', 'read_only' => false, 'type' => 'bool'],
  ],
];
$CONF['Preprocessor'] = [
  'columns' => [
    ['name' => 'preprocessorId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'name', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'url', 'read_only' => false, 'type' => 'str(512)'],
    ['name' => 'binaryName', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'keyspaceCommand', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'skipCommand', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'limitCommand', 'read_only' => false, 'type' => 'str(256)'],
  ],
];
$CONF['Pretask'] = [
  'columns' => [
    ['name' => 'pretaskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'attackCmd', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'chunkTime', 'read_only' => false, 'type' => 'int'],
    ['name' => 'statusTimer', 'read_only' => false, 'type' => 'int'],
    ['name' => 'color', 'read_only' => false, 'type' => 'str(20)'],
    ['name' => 'isSmall', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isCpuTask', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'useNewBench', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'priority', 'read_only' => false, 'type' => 'int'],
    ['name' => 'maxAgents', 'read_only' => false, 'type' => 'int'],
    ['name' => 'isMaskImport', 'read_only' => true, 'type' => 'bool', 'protected' => true],
    ['name' => 'crackerBinaryTypeId', 'read_only' => false, 'type' => 'int'],
  ],
];
$CONF['RefreshToken'] = [
  'columns' => [
    ['name' => 'refreshTokenId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'userId', 'read_only' => true, 'type' => 'int', 'relation' => 'User'],
    ['name' => 'tokenHash', 'read_only' => true, 'type' => 'str(64)', 'protected' => true, 'private' => true],
    ['name' => 'familyId', 'read_only' => true, 'type' => 'str(32)', 'protected' => true, 'private' => true],
    ['name' => 'issuedAt', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'endValid', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'usedAt', 'read_only' => true, 'null' => true, 'type' => 'int64'],
    ['name' => 'isRevoked', 'read_only' => true, 'type' => 'bool'],
  ],
];
$CONF['RegVoucher'] = [
  'columns' => [
    ['name' => 'regVoucherId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'voucher', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
  ],
];
$CONF['RightGroup'] = [
  'columns' => [
    ['name' => 'rightGroupId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'alias' => 'rightGroupId'],
    ['name' => 'groupName', 'read_only' => false, 'type' => 'str(50)', 'alias' => 'name'],
    ['name' => 'permissions', 'read_only' => false, 'type' => 'dict', 'subtype' => 'bool'],
  ],
];
$CONF['Session'] = [
  'columns' => [
    ['name' => 'sessionId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'userId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'User'],
    ['name' => 'sessionStartDate', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'lastActionDate', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'isOpen', 'read_only' => true, 'type' => 'bool', 'protected' => true],
    ['name' => 'sessionLifetime', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'sessionKey', 'read_only' => true, 'type' => 'str(256)', 'protected' => true],
  ],
];
$CONF['Speed'] = [
  'columns' => [
    ['name' => 'speedId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent'],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Task'],
    ['name' => 'speed', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'time', 'read_only' => true, 'type' => 'int64', 'protected' => true],
  ],
];
$CONF['StoredValue'] = [
  'columns' => [
    ['name' => 'storedValueId', 'read_only' => true, 'type' => 'str(50)', 'protected' => true],
    ['name' => 'val', 'read_only' => false, 'type' => 'str(256)'],
  ],
];
$CONF['Supertask'] = [
  'columns' => [
    ['name' => 'supertaskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'supertaskName', 'read_only' => false, 'type' => 'str(50)'],
    ['name' => 'crackerBinaryTypeId', 'read_only' => true, 'type' => 'int', 'relation' => 'CrackerBinaryType'],
  ],
];
$CONF['Task'] = [
  'columns' => [
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskName', 'read_only' => false, 'type' => 'str(256)'],
    ['name' => 'attackCmd', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'chunkTime', 'read_only' => false, 'type' => 'int'],
    ['name' => 'statusTimer', 'read_only' => false, 'type' => 'int'],
    ['name' => 'keyspace', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'keyspaceProgress', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'priority', 'read_only' => false, 'type' => 'int'],
    ['name' => 'maxAgents', 'read_only' => false, 'type' => 'int'],
    ['name' => 'color', 'read_only' => false, 'type' => 'str(20)', 'null' => true],
    ['name' => 'isSmall', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isCpuTask', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'useNewBench', 'read_only' => true, 'type' => 'bool'],
    ['name' => 'skipKeyspace', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'crackerBinaryId', 'read_only' => true, 'type' => 'int', 'relation' => 'CrackerBinary'],
    ['name' => 'crackerBinaryTypeId', 'read_only' => true, 'null' => true, 'type' => 'int', 'relation' => 'CrackerBinaryType'], // TODO: this will be removed in the future as it's redundant
    ['name' => 'taskWrapperId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'TaskWrapper'],
    ['name' => 'isArchived', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'notes', 'read_only' => false, 'type' => 'str(65535)'],
    ['name' => 'staticChunks', 'read_only' => true, 'type' => 'int'],
    ['name' => 'chunkSize', 'read_only' => true, 'type' => 'int64'],
    ['name' => 'forcePipe', 'read_only' => true, 'type' => 'bool'],
    ['name' => 'usePreprocessor', 'read_only' => true, 'type' => 'int', 'alias' => 'preprocessorId'],
    ['name' => 'preprocessorCommand', 'read_only' => false, 'type' => 'str(256)'],
  ],
];
$CONF['TaskDebugOutput'] = [
  'columns' => [
    ['name' => 'taskDebugOutputId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'relation' => 'Task'],
    ['name' => 'output', 'read_only' => true, 'type' => 'str(256)'],
  ],
];
$CONF['TaskWrapper'] = [
  'columns' => [
    ['name' => 'taskWrapperId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'priority', 'read_only' => false, 'type' => 'int'],
    ['name' => 'maxAgents', 'read_only' => false, 'type' => 'int'],
    ['name' => 'taskType', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldTaskTypeChoices],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Hashlist'],
    ['name' => 'accessGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'AccessGroup'],
    ['name' => 'taskWrapperName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'isArchived', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'cracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
  ],
];
$CONF['TaskWrapperDisplay'] = [
  'columns' => [
    ['name' => 'taskWrapperId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskWrapperPriority', 'read_only' => false, 'type' => 'int'],
    ['name' => 'taskWrapperMaxAgents', 'read_only' => false, 'type' => 'int'],
    ['name' => 'taskType', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldTaskTypeChoices],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Hashlist'],
    ['name' => 'accessGroupId', 'read_only' => false, 'type' => 'int', 'relation' => 'AccessGroup'],
    ['name' => 'taskWrapperName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'displayName', 'read_only' => false, 'type' => 'str(100)'],
    ['name' => 'taskWrapperIsArchived', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'cracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'null' => true],
    ['name' => 'taskName', 'read_only' => false, 'type' => 'str(256)', 'null' => true],
    ['name' => 'color', 'read_only' => false, 'type' => 'str(20)', 'null' => true],
    ['name' => 'attackCmd', 'read_only' => false, 'type' => 'str(65535)', 'null' => true],
    ['name' => 'chunkTime', 'read_only' => false, 'type' => 'int', 'null' => true],
    ['name' => 'statusTimer', 'read_only' => false, 'type' => 'int', 'null' => true],
    ['name' => 'keyspace', 'read_only' => true, 'type' => 'int64', 'protected' => true, 'null' => true],
    ['name' => 'keyspaceProgress', 'read_only' => true, 'type' => 'int64', 'protected' => true, 'null' => true],
    ['name' => 'taskPriority', 'read_only' => false, 'type' => 'int', 'null' => true],
    ['name' => 'taskMaxAgents', 'read_only' => false, 'type' => 'int', 'null' => true],
    ['name' => 'isSmall', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isCpuTask', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'taskIsArchived', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'taskUsePreprocessor', 'read_only' => true, 'type' => 'int', 'alias' => 'preprocessorId', 'null' => true],
    ['name' => 'hashlistName', 'read_only' => true, 'type' => 'str(100)', 'protected' => true],
    ['name' => 'hashCount', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashlistCracked', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashlistIsSecret', 'read_only' => true, 'type' => 'bool'],
    ['name' => 'hashTypeId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hashTypeDescription', 'read_only' => true, 'type' => 'str(256)', 'protected' => true],
    ['name' => 'groupName', 'read_only' => true, 'type' => 'str(50)', 'protected' => true],
  ],
];
$CONF['User'] = [
  'columns' => [
    ['name' => 'userId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'alias' => 'userId', 'public' => true],
    ['name' => 'username', 'read_only' => true, 'type' => 'str(100)', 'alias' => 'name', 'public' => true],
    ['name' => 'email', 'read_only' => false, 'type' => 'str(150)'],
    ['name' => 'passwordHash', 'read_only' => true, 'type' => 'str(256)', 'protected' => true, 'private' => true],
    ['name' => 'passwordSalt', 'read_only' => true, 'protected' => true, 'type' => 'str(256)', 'private' => true],
    ['name' => 'isValid', 'read_only' => false, 'type' => 'bool'],
    ['name' => 'isComputedPassword', 'read_only' => true, 'type' => 'bool', 'protected' => true,],
    ['name' => 'lastLoginDate', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'registeredSince', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'sessionLifetime', 'read_only' => false, 'type' => 'int', 'protected' => false],
    ['name' => 'rightGroupId', 'read_only' => false, 'type' => 'int', 'alias' => 'globalPermissionGroupId', 'relation' => 'RightGroup'],
  ],
  "dba_mapping" => true,
];
$CONF['Zap'] = [
  'columns' => [
    ['name' => 'zapId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'hash', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
    ['name' => 'solveTime', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Agent', 'null' => true],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'protected' => true, 'relation' => 'Hashlist'],
  ],
];
//
// Relations
//
$CONF['AccessGroupUser'] = [
  'columns' => [
    ['name' => 'accessGroupUserId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'accessGroupId', 'read_only' => true, 'type' => 'int', 'relation' => 'AccessGroup'],
    ['name' => 'userId', 'read_only' => true, 'type' => 'int', 'relation' => 'User'],
  ],
];
$CONF['AccessGroupAgent'] = [
  'columns' => [
    ['name' => 'accessGroupAgentId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'accessGroupId', 'read_only' => true, 'type' => 'int', 'relation' => 'accessGroup'],
    ['name' => 'agentId', 'read_only' => true, 'type' => 'int', 'relation' => 'Agent'],
  ],
];
$CONF['FileTask'] = [
  'columns' => [
    ['name' => 'fileTaskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'fileId', 'read_only' => true, 'type' => 'int', 'relation' => 'File'],
    ['name' => 'taskId', 'read_only' => true, 'type' => 'int', 'relation' => 'Task'],
  ],
];
$CONF['FilePretask'] = [
  'columns' => [
    ['name' => 'filePretaskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'fileId', 'read_only' => true, 'type' => 'int', 'relation' => 'File'],
    ['name' => 'pretaskId', 'read_only' => true, 'type' => 'int', 'relation' => 'PreTask'],
  ],
];
$CONF['SupertaskPretask'] = [
  'columns' => [
    ['name' => 'supertaskPretaskId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'supertaskId', 'read_only' => true, 'type' => 'int', 'relation' => 'Supertask'],
    ['name' => 'pretaskId', 'read_only' => true, 'type' => 'int', 'relation' => 'Pretask'],
    ['name' => 'priority', 'read_only' => false, 'type' => 'int'],
  ],
];
$CONF['HashlistHashlist'] = [
  'columns' => [
    ['name' => 'hashlistHashlistId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'parentHashlistId', 'read_only' => true, 'type' => 'int', 'relation' => 'Hashlist'],
    ['name' => 'hashlistId', 'read_only' => true, 'type' => 'int', 'relation' => 'Hashlist'],
  ],
];

$CONF['BackgroundJob'] = [
  'columns' => [
    ['name' => 'backgroundJobId', 'read_only' => true, 'type' => 'int', 'protected' => true],
    ['name' => 'jobType', 'read_only' => true, 'type' => 'str(100)', 'protected' => true],
    ['name' => 'payload', 'read_only' => true, 'type' => 'json', 'protected' => true],
    ['name' => 'status', 'read_only' => true, 'type' => 'int', 'protected' => true, 'choices' => $FieldBackgroundJobStatusChoices],
    ['name' => 'userId', 'read_only' => true, 'protected' => true, 'type' => 'int', 'relation' => 'User', 'null' => true],
    ['name' => 'createdAt', 'read_only' => true, 'type' => 'int64', 'protected' => true],
    ['name' => 'startedAt', 'read_only' => true, 'type' => 'int64', 'protected' => true, 'null' => true],
    ['name' => 'finishedAt', 'read_only' => true, 'type' => 'int64', 'protected' => true, 'null' => true],
    ['name' => 'exitCode', 'read_only' => true, 'type' => 'int', 'protected' => true, 'null' => true],
    ['name' => 'resultMessage', 'read_only' => true, 'type' => 'str(1024)', 'protected' => true, 'null' => true],
  ],
];

$CONF['_sqlx_migrations'] = [
  'columns' => [
    ['name' => 'version', 'read_only' => true, 'type' => 'str(256)', 'protected' => true],
    ['name' => 'description', 'read_only' => true, 'type' => 'str(65535)', 'protected' => true],
    ['name' => 'installed_on', 'read_only' => true, 'type' => 'datetime', 'protected' => true],
    ['name' => 'success', 'read_only' => true, 'type' => 'bool', 'protected' => true],
    ['name' => 'checksum', 'read_only' => true, 'type' => 'binary', 'protected' => true],
    ['name' => 'execution_time', 'read_only' => true, 'type' => 'int', 'protected' => true],
  ]
];

/**
 * @throws Exception
 */
function getTypingType($str, $nullable = false): string {
  if ($str == 'int' || $str == 'int64' || $str == 'uint64') {
    return ($nullable ? '?' : '') . 'int';
  }
  if (str_starts_with($str, "str(")) {
    return ($nullable ? '?' : '') . 'string';
  }
  if ($str == 'bool') {
    return ($nullable ? '?' : '') . 'int';
  }
  if ($str == 'array' || $str == 'dict') {
    return ($nullable ? '?' : '') . 'string';
  }
  if ($str == 'datetime') {
    return ($nullable ? '?' : '') . 'string';
  }
  if ($str == 'binary') {
    return ($nullable ? '?' : '') . 'string';
  }
  if ($str == 'json') {
    return ($nullable ? '?' : '') . 'string';
  }
  throw new Exception("Cannot convert type " . $str);
}

foreach ($CONF as $NAME => $MODEL_CONF) {
  $MODEL_CONF = array_merge(["dba_mapping" => false], $MODEL_CONF);
  $COLUMNS = array_map(fn(array $column): array => array_merge([
    "null" => false,
    "protected" => false,
    "private" => false,
    "public" => false,
    "dba_mapping" => false,
    "subtype" => "unset",
    "choices" => null,
    "alias" => $column["name"],
    // an absent "null" key means the column is nullable, while "null" => False makes it non-nullable
    "nullable" => !(array_key_exists("null", $column) && !$column["null"]),
  ], $column), $MODEL_CONF['columns']);
  $class = file_get_contents(dirname(__FILE__) . "/AbstractModel.template.txt");
  $class = str_replace("__MODEL_NAME__", $NAME, $class);
  $vars = array();
  $init = array();
  $keyVal = array();
  $class = str_replace("__MODEL_PK__", $COLUMNS[0]['name'], $class);
  $class = str_replace("__MODEL_PK_TYPE__", getTypingType($COLUMNS[0]['type'], false), $class);
  $features = array();
  $functions = array();
  $params = array();
  $variables = array();
  $crud_defines = array();
  foreach ($COLUMNS as $COLUMN) {
    $col = $COLUMN['name'];
    $type = getTypingType($COLUMN['type'], $COLUMN['nullable']);
    if (sizeof($vars) > 0) {
      $getter = "public function get" . strtoupper($col[0]) . substr($col, 1) . "(): $type {\n    return \$this->$col;\n  }";
      $setter = "public function set" . strtoupper($col[0]) . substr($col, 1) . "($type \$$col): void {\n    \$this->$col = \$$col;\n  }";
      $functions[] = $getter;
      $functions[] = $setter;
    }
    $params[] = "$type \$$col";
    $vars[] = "private $type \$$col;";
    $init[] = "\$this->$col = \$$col;";

    if ($COLUMN['choices'] !== null) {
      $choicesVal = '[';
      foreach ($COLUMN['choices'] as $CHOICE) {
        $key = is_string($CHOICE['key']) ? '"' . $CHOICE['key'] . '"' : $CHOICE['key'];
        $choicesVal .= $key . ' => "' . $CHOICE['label'] . '", ';
      }
      $choicesVal .= ']';
    }
    else {
      $choicesVal = '"unset"';
    }

    $features[] = "\$dict['$col'] = ['read_only' => " . ($COLUMN['read_only'] ? 'true' : 'false') . ', ' .
      '"type" => "' . $COLUMN['type'] . '", ' .
      '"subtype" => "' . $COLUMN['subtype'] . '", ' .
      '"choices" => ' . $choicesVal . ', ' .
      '"null" => ' . ($COLUMN['null'] ? 'true' : 'false') . ', ' .
      '"pk" => ' . (($col == $COLUMNS[0]['name']) ? 'true' : 'false') . ', ' .
      '"protected" => ' . ($COLUMN['protected'] ? 'true' : 'false') . ', ' .
      '"private" => ' . ($COLUMN['private'] ? 'true' : 'false') . ', ' .
      '"alias" => "' . $COLUMN['alias'] . '", ' .
      '"public" => ' . ($COLUMN['public'] ? 'true' : 'false') . ', ' .
      '"dba_mapping" => ' . ($COLUMN['dba_mapping'] ? 'true' : 'false') .
      (isset($COLUMN['sort_expression']) ? ', "sort_expression" => "' . $COLUMN['sort_expression'] . '"' : '') .
      '];';
    $keyVal[] = "\$dict['$col'] = \$this->$col;";
    $variables[] = "public const " . makeConstant($col) . " = \"$col\";";
  }
  $crud_prefix = $MODEL_CONF['permission_alias'] ?? $NAME;
  $crud_defines[] = "public const PERM_CREATE = \"perm" . $crud_prefix . "Create\";";
  $crud_defines[] = "public const PERM_READ = \"perm" . $crud_prefix . "Read\";";
  $crud_defines[] = "public const PERM_UPDATE = \"perm" . $crud_prefix . "Update\";";
  $crud_defines[] = "public const PERM_DELETE = \"perm" . $crud_prefix . "Delete\";";

  $class = str_replace("__MODEL_PARAMS__", implode(", ", $params), $class);
  $class = str_replace("__MODEL_VARS__", implode("\n  ", $vars), $class);
  $class = str_replace("__MODEL_PARAMS_INIT__", implode("\n    ", $init), $class);
  $class = str_replace("__MODEL_KEY_VAL__", implode("\n    ", $keyVal), $class);
  $class = str_replace("__MODEL_FEATURES__", implode("\n    ", $features), $class);
  $class = str_replace("__MODEL_GETTER_SETTER__", implode("\n\n  ", $functions), $class);
  $class = str_replace("__MODEL_VARIABLE_NAMES__", implode("\n  ", $variables), $class);
  $class = str_replace("__MODEL_PERMISSION_DEFINES__", implode("\n  ", $crud_defines), $class);

  file_put_contents(dirname(__FILE__) . "/" . $NAME . ".php", $class);

  $class = file_get_contents(dirname(__FILE__) . "/AbstractModelFactory.template.txt");
  $class = str_replace("__MODEL_NAME__", $NAME, $class);
  $class = str_replace("__MODEL_DBA_MAPPING__", ($MODEL_CONF['dba_mapping'] ? 'true' : 'false'), $class);
  $dict = [];
  $dict2 = [];
  $mapping = [];
  $streaming = [];
  foreach ($COLUMNS as $COLUMN) {
    $col = strtolower($COLUMN['name']);
    if (sizeof($dict) == 0) {
      $dict[] = "-1";
      $dict2[] = "\$dict['$col']";
    }
    else {
      $dict[] = "null";
      $dict2[] = "\$dict['$col']";
      if ($COLUMN['dba_mapping']) {
        $mapping[] = "\$dict['$col'] = \$dict['htp_$col'];";
      }
      if ($COLUMN['type'] == 'binary') {
        $streaming[] = "if (is_resource(\$dict['$col'])) {\n      \$t = stream_get_contents(\$dict['$col']);\n      fclose(\$dict['$col']);\n      \$dict['$col'] = bin2hex(\$t);\n    }";
      }
    }
  }
  $class = str_replace("__MODEL_DICT__", implode(", ", $dict), $class);
  $class = str_replace("__MODEL__DICT2__", implode(", ", $dict2), $class);

  if (count($mapping) > 0) {
    $class = str_replace("__MODEL_MAPPING_DICT__", "\n    " . implode("\n    ", $mapping), $class);
  }
  else {
    $class = str_replace("__MODEL_MAPPING_DICT__", "", $class);
  }

  if (count($streaming) > 0) {
    $class = str_replace("__MODEL_STREAMING_DICT__", "\n    " . implode("\n    ", $streaming), $class);
  }
  else {
    $class = str_replace("__MODEL_STREAMING_DICT__", "", $class);
  }

  file_put_contents(dirname(__FILE__) . "/" . $NAME . "Factory.php", $class);
}

$class = file_get_contents(dirname(__FILE__) . "/Factory.template.txt");
$static = array();
$functions = array();
$include_models = [];
foreach ($CONF as $NAME => $COLUMNS) {
  $include_models[] = "use Hashtopolis\\dba\\models\\{$NAME}Factory;";
  $accessor = str_replace('_', '', ucwords($NAME, '_'));
  $lowerName = strtolower($accessor[0]) . substr($accessor, 1);
  $static[] = "private static ?" . $NAME . "Factory \$" . $lowerName . "Factory = null;";
  $functions[] = "public static function get" . $accessor . "Factory(): " . $NAME . "Factory {\n    if (self::\$" . $lowerName . "Factory == null) {\n      \$f = new " . $NAME . "Factory();\n      self::\$" . $lowerName . "Factory = \$f;\n      return \$f;\n    }\n    else {\n      return self::\$" . $lowerName . "Factory;\n    }\n  }";
}
$class = str_replace("__MODEL_INCLUDE__", implode("\n", $include_models), $class);
$class = str_replace("__MODEL_STATIC__", implode("\n  ", $static), $class);
$class = str_replace("__MODEL_FUNCTIONS__", implode("\n\n  ", $functions), $class);

file_put_contents(dirname(__FILE__) . "/../Factory.php", $class);


function makeConstant($name) {
  $output = "";
  for ($i = 0; $i < strlen($name); $i++) {
    if ($name[$i] == strtoupper($name[$i]) && $i < strlen($name) - 1) {
      $output .= "_";
    }
    $output .= strtoupper($name[$i]);
  }
  return $output;
}
