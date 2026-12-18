import json
from pathlib import Path

import requests

from hashtopolis import Task, TaskWrapper
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class CreateDefaultsTest(BaseTest):
    """Attributes with a create default (getCreateDefaults()) may be left out of a create. Protected attributes, which
    only the server sets, have to be left out: a create or update that sends one is refused."""
    model_class = Task

    def _delete_after_test(self, url):
        """Delete what a raw request created once the test is done."""
        def delete():
            r = requests.delete(url, headers=self._headers())

            # 404: already deleted with its parent; BaseTest.tearDown() deletes the test hashlist, and with it its
            # tasks, before cleanups run
            self.assertIn(r.status_code, (200, 204, 404), f'cleanup of {url} failed: {r.text}')

        self.addCleanup(delete)

    def _headers(self):
        return {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/vnd.api+json'}

    def _create(self, endpoint, resource_type, testfile, change):
        attributes = json.loads(Path(__file__).parent.joinpath(f'testfiles/{testfile}').read_text('UTF-8'))
        change(attributes)

        body = {'data': {'type': resource_type, 'attributes': attributes}}

        r = requests.post(f'{APIV2}/ui/{endpoint}', headers=self._headers(), data=json.dumps(body))

        if r.status_code == 201:
            self._delete_after_test(f"{APIV2}/ui/{endpoint}/{r.json()['data']['id']}")

        return r

    def _create_task(self, change):
        hashlist = self.create_hashlist()

        def with_hashlist(attributes):
            attributes['hashlistId'] = int(hashlist.id)
            change(attributes)

        return self._create('tasks', 'task', 'task/create_task_001.json', with_hashlist)

    def test_task_without_is_archived(self):
        r = self._create_task(lambda attributes: attributes.pop('isArchived'))

        self.assertEqual(r.status_code, 201, r.text)
        task = r.json()['data']['attributes']
        self.assertFalse(task['isArchived'])
        self.assertFalse(TaskWrapper.objects.get(pk=task['taskWrapperId']).isArchived)

    def test_task_created_archived(self):
        r = self._create_task(lambda attributes: attributes.update(isArchived=True))

        self.assertEqual(r.status_code, 201, r.text)
        task = r.json()['data']['attributes']
        self.assertTrue(task['isArchived'])
        self.assertTrue(TaskWrapper.objects.get(pk=task['taskWrapperId']).isArchived)

    def test_hashlist_hash_count_is_counted_by_the_server(self):
        r = self._create('hashlists', 'hashlist', 'hashlist/create_hashlist_001.json', lambda attributes: None)

        self.assertEqual(r.status_code, 201, r.text)
        self.assertEqual(r.json()['data']['attributes']['hashCount'], 1)

    def test_hashlist_create_with_hash_count_is_refused(self):
        r = self._create('hashlists', 'hashlist', 'hashlist/create_hashlist_001.json',
                         lambda attributes: attributes.update(hashCount=0))

        self.assertEqual(r.status_code, 403, r.text)
        self.assertIn("Parameter(s) 'hashCount' not valid input", r.json().get('title'))

    def test_pretask_is_mask_import_is_set_by_the_server(self):
        r = self._create('pretasks', 'preTask', 'pretask/create_pretask_001.json', lambda attributes: None)

        self.assertEqual(r.status_code, 201, r.text)
        self.assertFalse(r.json()['data']['attributes']['isMaskImport'])

    def test_pretask_create_with_is_mask_import_is_refused(self):
        r = self._create('pretasks', 'preTask', 'pretask/create_pretask_001.json',
                         lambda attributes: attributes.update(isMaskImport=False))

        self.assertEqual(r.status_code, 403, r.text)
        self.assertIn("Parameter(s) 'isMaskImport' not valid input", r.json().get('title'))

    def test_pretask_update_of_is_mask_import_is_refused(self):
        pretask = self.create_pretask()
        body = {'data': {'type': 'preTask', 'id': int(pretask.id), 'attributes': {'isMaskImport': True}}}

        r = requests.patch(f'{APIV2}/ui/pretasks/{pretask.id}', headers=self._headers(), data=json.dumps(body))

        self.assertEqual(r.status_code, 403, r.text)
        self.assertIn("Key 'isMaskImport' is immutable", r.json().get('title'))
