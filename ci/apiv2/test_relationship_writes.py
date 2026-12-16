import requests

from hashtopolis import Agent, Hashlist
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class RelationshipWriteTest(BaseTest):
    """Relationship writes answer 204 No Content as the OpenAPI spec documents: they send no body, and JSON:API
    defines no 201 for relationship updates. A to-one PATCH the spec leaves out is refused."""

    def _request(self, method, path, data=None):
        headers = {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/json'}
        body = None if method == 'GET' else {'data': data}

        return requests.request(method, f'{APIV2}/ui/{path}', headers=headers, json=body)

    def test_to_one_patch_answers_no_content(self):
        group = self.create_accessgroup()
        hashlist = self.create_hashlist()

        # the admin has to stay a member of the hashlist's group to read and delete it afterwards
        membership = self._request('POST', f'accessgroups/{group.id}/relationships/userMembers',
                                   [{'type': 'user', 'id': 1}])

        self.assertEqual(204, membership.status_code, membership.text)

        r = self._request('PATCH', f'hashlists/{hashlist.id}/relationships/accessGroup',
                          {'type': 'accessGroup', 'id': group.id})

        self.assertEqual(204, r.status_code, r.text)
        self.assertEqual(group.id, Hashlist.objects.get(pk=hashlist.id).accessGroupId)

    def test_to_one_patch_clears_a_nullable_relationship(self):
        agent = self.create_agent()
        path = f'agents/{agent.id}/relationships/user'

        assigned = self._request('PATCH', path, {'type': 'user', 'id': 1})

        self.assertEqual(204, assigned.status_code, assigned.text)
        self.assertEqual(1, Agent.objects.get(pk=agent.id).userId)

        cleared = self._request('PATCH', path, None)

        self.assertEqual(204, cleared.status_code, cleared.text)
        self.assertIsNone(Agent.objects.get(pk=agent.id).userId)

    def test_to_one_patch_of_an_immutable_key_is_refused(self):
        """The spec leaves out to-one PATCH routes like this one, whose key the runtime never lets change."""
        hashlist = self.create_hashlist()
        hashes = self._request('GET', f'hashes?filter[hashlistId]={hashlist.id}')

        self.assertEqual(200, hashes.status_code, hashes.text)

        hash_id = hashes.json()['data'][0]['id']

        r = self._request('PATCH', f'hashes/{hash_id}/relationships/hashlist', {'type': 'hashlist', 'id': hashlist.id})

        self.assertEqual(403, r.status_code, r.text)
        self.assertIn('immutable', r.text)
