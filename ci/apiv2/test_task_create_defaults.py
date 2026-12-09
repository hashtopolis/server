import json
from pathlib import Path

import requests

from hashtopolis import Task
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class TaskCreateDefaultsTest(BaseTest):
    model_class = Task

    def _headers(self):
        return {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/vnd.api+json'}

    def _create(self, change):
        hashlist = self.create_hashlist()
        attributes = json.loads(Path(__file__).parent.joinpath('testfiles/task/create_task_001.json').read_text('UTF-8'))
        attributes['hashlistId'] = int(hashlist.id)
        change(attributes)
        body = {'data': {'type': 'task', 'attributes': attributes}}

        r = requests.post(f'{APIV2}/ui/tasks', headers=self._headers(), data=json.dumps(body))

        if r.status_code == 201:
            self.addCleanup(requests.delete, f"{APIV2}/ui/tasks/{r.json()['data']['id']}", headers=self._headers())

        return r

    def test_create_without_is_archived(self):
        r = self._create(lambda attributes: attributes.pop('isArchived'))

        self.assertEqual(r.status_code, 201, r.text)
        self.assertFalse(r.json()['data']['attributes']['isArchived'])

    def test_create_archived(self):
        r = self._create(lambda attributes: attributes.update(isArchived=True))

        self.assertEqual(r.status_code, 201, r.text)
        self.assertTrue(r.json()['data']['attributes']['isArchived'])
