import requests

from hashtopolis import Hashlist, HealthCheck, Task
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class BulkPatchTest(BaseTest):
    """A bulk PATCH checks every record like a single PATCH, before it writes anything."""
    model_class = Hashlist

    def _bulk_patch(self, endpoint, records):
        headers = {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/json'}

        return requests.patch(f'{APIV2}/ui/{endpoint}', headers=headers, json={'data': records})

    def test_value_outside_the_choices_is_refused(self):
        healthcheck = self.create_healthcheck()

        r = self._bulk_patch('healthchecks', [
            {'type': 'healthCheck', 'id': int(healthcheck.id), 'attributes': {'checkType': 3200}}
        ])

        self.assertEqual(400, r.status_code, r.text)
        self.assertIn("Key 'checkType' value is not valid", r.json().get('title'))
        self.assertEqual(0, HealthCheck.objects.get(pk=healthcheck.id).checkType)

    def test_too_long_string_is_refused(self):
        task = self.create_task(self.create_hashlist())

        r = self._bulk_patch('tasks', [{'type': 'task', 'id': int(task.id), 'attributes': {'color': 'a' * 21}}])

        self.assertEqual(400, r.status_code, r.text)
        self.assertIn('is too long', r.json().get('title'))
        self.assertEqual(task.color, Task.objects.get(pk=task.id).color)

    def test_value_of_the_wrong_type_is_refused(self):
        hashlist = self.create_hashlist()

        r = self._bulk_patch('hashlists', [
            {'type': 'hashlist', 'id': int(hashlist.id), 'attributes': {'isArchived': '1'}}
        ])

        self.assertEqual(400, r.status_code, r.text)
        self.assertIn("Key 'isArchived' is not of type boolean", r.json().get('title'))
        self.assertFalse(Hashlist.objects.get(pk=hashlist.id).isArchived)

    def test_one_bad_record_refuses_the_whole_batch(self):
        first = self.create_hashlist()
        second = self.create_hashlist()

        r = self._bulk_patch('hashlists', [
            {'type': 'hashlist', 'id': int(first.id), 'attributes': {'isArchived': True}},
            {'type': 'hashlist', 'id': int(second.id), 'attributes': {'isArchived': 'yes'}},
        ])

        self.assertEqual(400, r.status_code, r.text)
        self.assertFalse(Hashlist.objects.get(pk=first.id).isArchived)

    def test_record_without_attributes_is_refused(self):
        hashlist = self.create_hashlist()

        r = self._bulk_patch('hashlists', [{'type': 'hashlist', 'id': int(hashlist.id)}])

        self.assertEqual(400, r.status_code, r.text)

    def test_valid_records_are_written(self):
        first = self.create_hashlist()
        second = self.create_hashlist()

        r = self._bulk_patch('hashlists', [
            {'type': 'hashlist', 'id': int(first.id), 'attributes': {'isArchived': True}},
            {'type': 'hashlist', 'id': int(second.id), 'attributes': {'isArchived': True}},
        ])

        self.assertEqual(204, r.status_code, r.text)
        self.assertTrue(Hashlist.objects.get(pk=first.id).isArchived)
        self.assertTrue(Hashlist.objects.get(pk=second.id).isArchived)
