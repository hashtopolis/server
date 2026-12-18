import json
import time

import requests

from hashtopolis import HashtopolisConnector, HashtopolisConfig
from utils import BaseTest


class HttpMethodsTest(BaseTest):
    def test_empty_body(self):
        config = HashtopolisConfig()
        conn = HashtopolisConnector('/ui/users', config)
        conn.authenticate()

        headers = conn._headers
        uri = conn._api_endpoint + conn._model_uri

        r = requests.get(uri, headers=headers)
        values = r.json().get('jsonapi')

        self.assertGreaterEqual(len(values), 1)

    # TODO: Test for non-empty body which should fail
    # TODO: Test for invalid parameters

    def _create_named_preprocessor(self, label):
        stamp = int(time.time() * 1000)
        return self.create_preprocessor(extra_payload={'name': f'patch-body-{label}-{stamp}'})

    def _preprocessor_uri(self, conn, preprocessor):
        return conn._api_endpoint + conn._model_uri + f'/{preprocessor.id}'

    def _connect(self):
        conn = HashtopolisConnector('/ui/preprocessors', HashtopolisConfig())
        conn.authenticate()
        return conn

    def _patch(self, preprocessor, data):
        conn = self._connect()

        headers = dict(conn._headers)
        headers['Content-Type'] = 'application/vnd.api+json'

        return requests.patch(self._preprocessor_uri(conn, preprocessor), headers=headers, data=json.dumps({'data': data}))

    def _name_of(self, preprocessor):
        conn = self._connect()
        r = requests.get(self._preprocessor_uri(conn, preprocessor), headers=conn._headers)
        return r.json()['data']['attributes']['name']

    def test_patch_requires_the_id(self):
        preprocessor = self._create_named_preprocessor('no-id')

        r = self._patch(preprocessor, {'type': 'preprocessor', 'attributes': {'name': 'renamed'}})

        self.assertEqual(r.status_code, 400)
        self.assertEqual(r.headers['Content-Type'], 'application/problem+json')
        self.assertIn('integer id', r.json().get('title'))
        self.assertEqual(self._name_of(preprocessor), preprocessor.name)

    def test_patch_requires_the_attributes(self):
        preprocessor = self._create_named_preprocessor('no-attributes')

        r = self._patch(preprocessor, {'type': 'preprocessor', 'id': preprocessor.id})

        self.assertEqual(r.status_code, 400)
        self.assertIn('attributes', r.json().get('title'))

    def test_patch_refuses_the_id_of_another_object(self):
        preprocessor = self._create_named_preprocessor('target')
        other = self._create_named_preprocessor('other')

        r = self._patch(preprocessor, {'type': 'preprocessor', 'id': other.id, 'attributes': {'name': 'renamed'}})

        self.assertEqual(r.status_code, 409)
        self.assertIn('does not match', r.json().get('title'))
        self.assertEqual(self._name_of(preprocessor), preprocessor.name)
        self.assertEqual(self._name_of(other), other.name)

    def test_patch_refuses_a_fractional_id(self):
        """An (int) cast turned 1.9 into 1, so a body naming another object updated the one in the path."""
        preprocessor = self._create_named_preprocessor('fractional-id')

        for fractional_id in (int(preprocessor.id) + 0.9, f'{preprocessor.id}.9'):
            with self.subTest(id=fractional_id):
                r = self._patch(preprocessor, {'type': 'preprocessor', 'id': fractional_id, 'attributes': {'name': 'renamed'}})

                self.assertEqual(r.status_code, 400, r.text)
                self.assertIn('integer id', r.json().get('title'))

        self.assertEqual(self._name_of(preprocessor), preprocessor.name)

    def test_patch_accepts_the_id_as_a_string_of_digits(self):
        preprocessor = self._create_named_preprocessor('string-id')
        renamed = f'{preprocessor.name}-renamed'

        r = self._patch(preprocessor, {'type': 'preprocessor', 'id': str(preprocessor.id), 'attributes': {'name': renamed}})

        self.assertEqual(r.status_code, 200, r.text)
        self.assertEqual(self._name_of(preprocessor), renamed)
