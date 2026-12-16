import requests

from hashtopolis import Hashlist
from utils import BaseTest, get_bearer_token, get_hashtopolis_uri

APIV2 = get_hashtopolis_uri() + '/api/v2'


class RelationshipWriteTest(BaseTest):
    """Relationship writes answer 204 No Content as the OpenAPI spec documents: they send no body, and JSON:API
    defines no 201 for relationship updates."""

    def _request(self, method, path, data=None):
        headers = {'Authorization': f'Bearer {get_bearer_token()}', 'Content-Type': 'application/json'}
        body = None if method == 'GET' else {'data': data}

        return requests.request(method, f'{APIV2}/ui/{path}', headers=headers, json=body)

    def _member_ids(self, group_id):
        r = self._request('GET', f'accessgroups/{group_id}/relationships/userMembers')

        self.assertEqual(200, r.status_code, r.text)

        return [int(member['id']) for member in r.json()['data']]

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

    def test_to_many_post_and_delete_answer_no_content(self):
        group = self.create_accessgroup()
        member = [{'type': 'user', 'id': 1}]

        added = self._request('POST', f'accessgroups/{group.id}/relationships/userMembers', member)

        self.assertEqual(204, added.status_code, added.text)
        self.assertIn(1, self._member_ids(group.id))

        removed = self._request('DELETE', f'accessgroups/{group.id}/relationships/userMembers', member)

        self.assertEqual(204, removed.status_code, removed.text)
        self.assertNotIn(1, self._member_ids(group.id))
