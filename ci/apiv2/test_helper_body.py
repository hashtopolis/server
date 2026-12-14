import base64
import json

import requests

from hashtopolis import HashtopolisConnector, HashtopolisConfig
from utils import BaseTest


class HelperBodyTest(BaseTest):
    def _post(self, helper, data=None):
        conn = HashtopolisConnector('/helper/', HashtopolisConfig())
        conn.authenticate()

        headers = {'Authorization': conn._headers['Authorization']}
        uri = conn._api_endpoint + '/helper/' + helper

        if data is None:
            return requests.post(uri, headers=headers)

        headers['Content-Type'] = 'application/json'

        return requests.post(uri, headers=headers, data=data)

    def test_missing_body_reports_the_required_fields(self):
        r = self._post('searchHashes')

        self.assertEqual(r.status_code, 400)
        self.assertEqual(r.headers['Content-Type'], 'application/problem+json')
        self.assertIn("Required parameter(s) 'searchData, separator, isSalted'", r.json().get('title'))

    def test_empty_json_body_reports_the_required_fields(self):
        """An empty body with a JSON content type is no body, not malformed JSON."""
        r = self._post('searchHashes', '')

        self.assertEqual(r.status_code, 400)
        self.assertIn("Required parameter(s) 'searchData, separator, isSalted'", r.json().get('title'))

    def test_helper_without_fields_needs_no_body(self):
        for data in (None, '', '{}'):
            with self.subTest(body=data):
                r = self._post('rebuildChunkCache', data)

                self.assertEqual(r.status_code, 200, r.text)

    def test_body_has_to_be_an_object(self):
        """Decoded to a PHP array, [] is the same as {} and null the same as no body, so a helper without fields
        would run on them."""
        for data in (json.dumps(['searchData']), '[]', 'null', '42', '"abc"'):
            with self.subTest(body=data):
                r = self._post('rebuildChunkCache', data)

                self.assertEqual(r.status_code, 400, r.text)
                self.assertIn('JSON object', r.json().get('title'))

    def test_import_cracked_hashes_without_overwrite(self):
        hashlist = self.create_hashlist()
        body = {
            'hashlistId': hashlist.id,
            'sourceType': 'paste',
            'sourceData': base64.b64encode(b'cc03e747a6afbbcbf8be7668acfebee5:test123').decode(),
            'separator': ':',
        }

        r = self._post('importCrackedHashes', json.dumps(body))

        self.assertEqual(r.status_code, 200, r.text)
        self.assertIn('meta', r.json())
