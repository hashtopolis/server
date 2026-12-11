import requests

from hashtopolis import Agent, Hashlist
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class RelationshipWriteTest(BaseTest):
    """Relationship writes answer 204 No Content as the OpenAPI spec documents: they send no body, and JSON:API
    defines no 201 for relationship updates."""

    def _request(self, method, path, data):
        headers = {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/json'}
        return requests.request(method, f'{APIV2}/ui/{path}', headers=headers, json={'data': data})

    def test_to_one_patch_answers_no_content(self):
        # the group first, so the cleanup deletes the hashlist that references it before the group
        group = self.create_accessgroup()
        hashlist = self.create_hashlist()

        # the admin has to stay a member of the hashlist's group to read and delete it afterwards
        membership = self._request('POST', f'accessgroups/{group.id}/relationships/userMembers',
                                   [{'type': 'user', 'id': 1}])
        self.assertEqual(204, membership.status_code, membership.text)

        r = self._request('PATCH', f'hashlists/{hashlist.id}/relationships/accessGroup',
                          {'type': 'accessGroup', 'id': group.id})

        self.assertEqual(204, r.status_code, r.text)
        self.assertEqual('', r.text)
        self.assertEqual(group.id, Hashlist.objects.get(pk=hashlist.id).accessGroupId)

    def test_to_many_post_and_delete_answer_no_content(self):
        group = self.create_accessgroup()
        member = [{'type': 'user', 'id': 1}]

        added = self._request('POST', f'accessgroups/{group.id}/relationships/userMembers', member)
        removed = self._request('DELETE', f'accessgroups/{group.id}/relationships/userMembers', member)

        self.assertEqual(204, added.status_code, added.text)
        self.assertEqual('', added.text)
        self.assertEqual(204, removed.status_code, removed.text)
        self.assertEqual('', removed.text)

    def test_to_one_patch_clears_a_nullable_relationship(self):
        agent = self.create_agent()
        path = f'agents/{agent.id}/relationships/user'

        assigned = self._request('PATCH', path, {'type': 'user', 'id': 1})
        cleared = self._request('PATCH', path, None)

        self.assertEqual(204, assigned.status_code, assigned.text)
        self.assertEqual(204, cleared.status_code, cleared.text)
        self.assertIsNone(Agent.objects.get(pk=agent.id).userId)

    def test_to_one_patch_of_an_immutable_key_is_refused(self):
        """The spec leaves out to-one PATCH routes like this one, whose key the runtime never lets change."""
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist)

        r = self._request('PATCH', f'tasks/{task.id}/relationships/hashlist', {'type': 'hashlist', 'id': hashlist.id})

        self.assertEqual(403, r.status_code, r.text)
        self.assertIn('immutable', r.text)
