-- The keyspace of tasks is calculated by the server now, agents only get
-- tasks whose keyspace is known and never measure it themselves anymore.
-- Transition for existing tasks: every task which is not archived and has no
-- keyspace yet gets a pending keyspace calculation job, the next run of the
-- background job runner calculates it. Without it these tasks would never be
-- handed out to agents again.
INSERT INTO `BackgroundJob` (`jobType`, `payload`, `status`, `userId`, `createdAt`)
  SELECT 'calculate_keyspace',
         JSON_OBJECT('taskId', t.`taskId`),
         0, NULL, UNIX_TIMESTAMP()
  FROM `Task` t
  WHERE t.`keyspace` = 0 AND t.`isArchived` = 0;
