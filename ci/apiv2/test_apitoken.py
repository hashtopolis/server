import base64
import json
import time

import requests

from hashtopolis import Model, User

from utils import (ApiToken, BaseTest, create_apitoken_raw, create_restricted_user,
                   do_create_globalpermissiongroup)


def _decode_jwt_scope(token):
    """Decode the JWT payload (without signature verification) and return the parsed scope dict."""
    payload_b64 = token.split('.')[1]
    payload_b64 += '=' * (-len(payload_b64) % 4)
    payload = json.loads(base64.urlsafe_b64decode(payload_b64))
    return json.loads(payload['scope'])


class ApiTokenTest(BaseTest):
    model_class = ApiToken

    def create_test_object(self, *nargs, **kwargs):
        return self.create_apitoken(*nargs, **kwargs)

    def test_create(self):
        model_obj = self.create_test_object()
        self._test_create(model_obj)

    def test_expandables(self):
        model_obj = self.create_test_object()
        expandables = ['user']
        self._test_expandables(model_obj, expandables)

    def test_acl(self):
        model_obj = self.create_test_object()
        self._test_acl_list(model_obj, {'permJwtApiKeyRead': True})
        self._test_acl_count(model_obj, {'permJwtApiKeyRead': True})

    def test_token_scope_admin_grants_requested(self):
        """Admin holds every legacy permission, so any requested scope must be granted in the JWT."""
        model_obj = self.create_test_object()
        scope = _decode_jwt_scope(model_obj.token)
        self.assertTrue(scope['permHashlistRead'])

    def test_token_scope_intersection_grants_permitted(self):
        """A restricted user is granted a requested scope they hold via the legacy permission mapping."""
        auth = create_restricted_user(self, {
            'permHashlistRead': True,
            'permJwtApiKeyCreate': True,
        })
        model_obj = create_apitoken_raw(self, auth, ['permHashlistRead'])
        scope = _decode_jwt_scope(model_obj.token)
        self.assertTrue(scope['permHashlistRead'])

    def test_token_scope_intersection_denies_unpermitted(self):
        """A restricted user must NOT receive a scope they do not have, even if they request it."""
        auth = create_restricted_user(self, {
            'permHashlistRead': True,
            'permJwtApiKeyCreate': True,
        })
        model_obj = create_apitoken_raw(self, auth, ['permHashlistRead', 'permFileRead'])
        scope = _decode_jwt_scope(model_obj.token)
        self.assertTrue(scope['permHashlistRead'])
        self.assertFalse(scope['permFileRead'])

    def test_token_scope_follows_current_right_group_not_login_token(self):
        """Scopes are capped by the user's right group at issuance, not the one their login token remembers.

        The login token carries the user's right group, and an API token keeps its scopes for its whole
        lifetime. A user moved to a weaker group after logging in must not be able to mint an API token
        holding the permissions of the old group.
        """
        username, password = create_restricted_user(self, {
            'permHashlistRead': True,
            'permJwtApiKeyCreate': True,
        })
        connector = ApiToken.objects.get_conn()
        r = requests.post(connector._api_endpoint + '/auth/token', auth=(username, password))
        self.assertEqual(201, r.status_code, r.text)
        login_token = r.json()['token']

        weaker_group = do_create_globalpermissiongroup(permissions={'permJwtApiKeyCreate': True})
        user = User.objects.get(name=username)
        user.globalPermissionGroupId = weaker_group.id
        user.save()
        # the user is deleted first at cleanup, so the group is no longer in use when it is deleted
        self.obj_heap.insert(0, weaker_group)

        now = int(time.time())
        payload = {'data': {'type': 'ApiToken', 'attributes': {
            'scopes': ['permHashlistRead'],
            'startValid': now,
            'endValid': now + 3600,
            'tokenName': 'pytest-token',
            'isRevoked': False,
        }}}
        r = requests.post(connector._api_endpoint + '/ui/apiTokens',
                          headers={'Authorization': f'Bearer {login_token}', 'Content-Type': 'application/json'},
                          data=json.dumps(payload))
        self.assertEqual(201, r.status_code, r.text)
        token = ApiToken(**r.json()['data'])
        self.delete_after_test(token)

        self.assertFalse(_decode_jwt_scope(token.token)['permHashlistRead'])
