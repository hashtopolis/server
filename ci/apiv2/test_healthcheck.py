import json

import requests

from hashtopolis import HealthCheck
from utils import BaseTest


class HealthCheckAgentTest(BaseTest):
    model_class = HealthCheck

    def create_test_object(self, *nargs, **kwargs):
        return self.create_healthcheck(*nargs, **kwargs)

    def test_create(self):
        model_obj = self.create_test_object()
        self._test_create(model_obj)

    def test_patch(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'crackerBinaryId', 1)

    def test_delete(self):
        model_obj = self.create_test_object(delete=False)
        self._test_delete(model_obj)

    def test_expandables(self):
        model_obj = self.create_test_object()
        expandables = ['crackerBinary', 'healthCheckAgents']
        self._test_expandables(model_obj, expandables)

    def _endpoint(self):
        """The health check endpoint and the headers of a JSON request to it."""
        connector = HealthCheck.objects.get_conn()
        connector.authenticate()

        return connector._api_endpoint + '/ui/healthchecks', {**connector._headers, 'Content-Type': 'application/json'}

    def _create_raw(self, attributes):
        """POST a health check with the given attributes, return the response and delete the health check
        again when it was created."""
        uri, headers = self._endpoint()
        base = {'checkType': 0, 'crackerBinaryId': 1, 'hashtypeId': 0}
        payload = {'data': {'type': 'healthCheck', 'attributes': {**base, **attributes}}}

        response = requests.post(uri, headers=headers, data=json.dumps(payload))

        if response.status_code == 201:
            deleted = requests.delete(f"{uri}/{response.json()['data']['id']}", headers=headers)
            self.assertEqual(204, deleted.status_code, deleted.text)

        return response

    def test_bcrypt_hashtype_is_accepted(self):
        response = self._create_raw({'hashtypeId': 3200})

        self.assertEqual(201, response.status_code, response.text)
        attributes = response.json()['data']['attributes']
        self.assertEqual(3200, attributes['hashtypeId'])
        self.assertEqual(0, attributes['checkType'])

    def test_unsupported_hashtype_is_refused(self):
        response = self._create_raw({'hashtypeId': 1000})

        self.assertEqual(400, response.status_code, response.text)
        self.assertIn("Key 'hashtypeId' value is not valid", response.json().get('title'))

    def test_hash_mode_as_check_type_is_refused(self):
        response = self._create_raw({'checkType': 3200, 'hashtypeId': 3200})

        self.assertEqual(400, response.status_code, response.text)
        self.assertIn("Key 'checkType' value is not valid", response.json().get('title'))

    def test_check_type_update_is_limited_to_brute_force(self):
        model_obj = self.create_test_object()
        uri, headers = self._endpoint()
        payload = {'data': {'type': 'healthCheck', 'id': int(model_obj.id), 'attributes': {'checkType': 3200}}}

        response = requests.patch(f'{uri}/{model_obj.id}', headers=headers, data=json.dumps(payload))

        self.assertEqual(400, response.status_code, response.text)
        self.assertIn("Key 'checkType' value is not valid", response.json().get('title'))
        self.assertEqual(0, HealthCheck.objects.get(pk=model_obj.id).checkType)
