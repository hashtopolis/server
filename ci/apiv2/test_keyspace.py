import requests

from hashtopolis import Task
from utils import (BaseTest, BackgroundJob, do_create_agentassignent, do_create_dummy_agent,
                   run_background_job_runner, set_task_keyspace)

# hashcat reports the keyspace of a mask attack without the positions its kernel
# amplifies: for '?d?d?d?d?d' and hash-type 0 (the one of the test hashlists) that is 10^4
MASK_ATTACK = '#HL# -a3 ?d?d?d?d?d'
MASK_KEYSPACE = 10000


def keyspace_jobs_of_task(task_id):
    return [job for job in BackgroundJob.objects.all()
            if job.jobType == 'calculate_keyspace' and job.payload.get('taskId') == task_id]


def post_helper(name, payload):
    connector = BackgroundJob.objects.get_conn()
    connector.authenticate()
    headers = {**connector._headers, 'Content-Type': 'application/json'}
    return requests.post(connector._api_endpoint + '/helper/' + name, headers=headers, json=payload)


class KeyspaceCalculationTest(BaseTest):
    """The keyspace of a task is calculated by the server in a background job, agents only get tasks
    whose keyspace is known."""

    def _create_uncalculated_task(self, extra_payload=None):
        payload = {'attackCmd': MASK_ATTACK, 'preprocessorId': 0, 'preprocessorCommand': '',
                   'skipKeyspace': 0}
        payload.update(extra_payload or {})
        return self.create_task(self.create_hashlist(), extra_payload=payload, file_id='004', keyspace=None)

    def _delete_jobs(self, task_id):
        for job in keyspace_jobs_of_task(task_id):
            job.delete()

    def test_creating_a_task_enqueues_the_calculation(self):
        task = self._create_uncalculated_task()
        self.assertEqual(task.keyspace, 0)

        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(len(jobs), 1)
        self.assertEqual(jobs[0].status, 0)
        # enqueued by the system, not by the user who created the task
        self.assertIsNone(jobs[0].userId)

    def test_task_without_keyspace_is_not_handed_out(self):
        task = self._create_uncalculated_task()
        dummy_agent, agent = do_create_dummy_agent()
        self.delete_after_test(agent)
        do_create_agentassignent(agent, task)

        dummy_agent.get_task()
        self.assertEqual(dummy_agent.task['taskId'], None, dummy_agent.task)

        set_task_keyspace(task.id, MASK_KEYSPACE)
        do_create_agentassignent(agent, task)
        dummy_agent.get_task()
        self.assertEqual(dummy_agent.task['taskId'], task.id, dummy_agent.task)

    def test_runner_calculates_keyspace_with_the_cracker(self):
        """End to end: the runner runs the hashcat binary of the task on the server."""
        task = self._create_uncalculated_task()

        run_background_job_runner()

        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(len(jobs), 1)
        self.assertEqual(jobs[0].status, 2, jobs[0].resultMessage)
        self.assertEqual(Task.objects.get(id=task.id).keyspace, MASK_KEYSPACE)

    def test_failed_calculation_leaves_task_unavailable(self):
        task = self._create_uncalculated_task({'attackCmd': '#HL# -a 0 does-not-exist.txt'})

        run_background_job_runner()

        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(len(jobs), 1)
        self.assertEqual(jobs[0].status, -1)
        self.assertTrue(jobs[0].resultMessage)
        self.assertEqual(Task.objects.get(id=task.id).keyspace, 0)

    def test_rejected_option_fails_the_calculation(self):
        task = self._create_uncalculated_task({'attackCmd': MASK_ATTACK + ' --potfile-path=x.pot'})

        run_background_job_runner()

        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(jobs[0].status, -1)
        self.assertIn('--potfile-path', jobs[0].resultMessage)
        self.assertEqual(Task.objects.get(id=task.id).keyspace, 0)

    def test_recalculate_helper_enqueues_a_new_calculation(self):
        task = self._create_uncalculated_task()
        self._delete_jobs(task.id)

        response = post_helper('recalculateKeyspace', {'taskId': task.id})
        self.assertEqual(response.status_code, 200, response.text)

        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(len(jobs), 1)
        # explicitly asked for by a user, the test has to clean it up
        self.assertIsNotNone(jobs[0].userId)
        self._delete_jobs(task.id)

    def test_recalculate_helper_rejects_already_scheduled_calculation(self):
        # creating the task already scheduled its calculation, which is still pending
        task = self._create_uncalculated_task()

        response = post_helper('recalculateKeyspace', {'taskId': task.id})
        self.assertEqual(response.status_code, 409, response.text)
        self.assertEqual(len(keyspace_jobs_of_task(task.id)), 1)

    def test_recalculate_helper_rejects_task_with_keyspace(self):
        task = self.create_task(self.create_hashlist())

        response = post_helper('recalculateKeyspace', {'taskId': task.id})
        self.assertEqual(response.status_code, 409, response.text)

    def test_purge_enqueues_recalculation(self):
        task = self.create_task(self.create_hashlist())
        self.assertNotEqual(task.keyspace, 0)
        self._delete_jobs(task.id)

        response = post_helper('purgeTask', {'taskId': task.id})
        self.assertEqual(response.status_code, 200, response.text)

        self.assertEqual(Task.objects.get(id=task.id).keyspace, 0)
        jobs = keyspace_jobs_of_task(task.id)
        self.assertEqual(len(jobs), 1)
        self.assertEqual(jobs[0].status, 0)
