import json
from pathlib import Path

import requests

from hashtopolis import Task
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class TaskColorTest(BaseTest):
    model_class = Task

    def _headers(self):
        return {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/vnd.api+json'}

    def _color_of(self, task_id):
        r = requests.get(f'{APIV2}/ui/tasks/{task_id}', headers={'Authorization': f'Bearer {get_bearer_token()}'})
        return r.json()['data']['attributes']['color']

    def _patch_color(self, task, color):
        body = {'data': {'type': 'task', 'id': task.id, 'attributes': {'color': color}}}
        return requests.patch(f'{APIV2}/ui/tasks/{task.id}', headers=self._headers(), data=json.dumps(body))

    def test_create_without_color(self):
        hashlist = self.create_hashlist()
        attributes = json.loads(Path(__file__).parent.joinpath('testfiles/task/create_task_001.json').read_text('UTF-8'))
        del attributes['color']
        attributes['hashlistId'] = int(hashlist.id)
        body = {'data': {'type': 'task', 'attributes': attributes}}

        r = requests.post(f'{APIV2}/ui/tasks', headers=self._headers(), data=json.dumps(body))

        if r.status_code == 201:
            self.addCleanup(requests.delete, f"{APIV2}/ui/tasks/{r.json()['data']['id']}", headers=self._headers())

        self.assertEqual(r.status_code, 201, r.text)
        self.assertIsNone(r.json()['data']['attributes']['color'])

    def test_create_stores_the_digits_without_hash(self):
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist, extra_payload={'color': '#A1b2C3'})

        self.assertEqual(self._color_of(task.id), 'A1b2C3')

    def test_create_with_something_else_means_no_color(self):
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist, extra_payload={'color': 'blue, my favourite'})

        self.assertIsNone(self._color_of(task.id))

    def test_patch_uses_the_same_rule(self):
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist)

        with_hash = self._patch_color(task, '#00ff00')
        color_with_hash = self._color_of(task.id)
        cleared = self._patch_color(task, '')
        color_cleared = self._color_of(task.id)

        self.assertEqual(with_hash.status_code, 200, with_hash.text)
        self.assertEqual(color_with_hash, '00ff00')
        self.assertEqual(cleared.status_code, 200, cleared.text)
        self.assertIsNone(color_cleared)
