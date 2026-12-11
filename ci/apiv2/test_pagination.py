from hashtopolis import AccessGroup, Hash, Hashlist, HashType, User
from hashtopolis import HashtopolisConnector, HashtopolisConfig
from utils import BaseTest, create_apitoken_raw, create_restricted_user, request_with_api_token
import json
import requests
from base64 import b64encode


class PaginationTest(BaseTest):
    model_class = HashType

    def pagination_test_helper(self, after, size):
        after_dict = {"primary": {"hashTypeId": after}}
        after_param = b64encode(json.dumps(after_dict).encode('utf-8')).decode('utf-8')
        objs = HashType.objects.paginate(size=size, after=after_param).get_pagination()
        all_objs = list(HashType.objects.all())
        index = None
        for idx, obj in enumerate(all_objs):
            if obj.id > after:
                index = idx
                break

        self.assertIsNotNone(index)
        self.assertEqual(objs, all_objs[index:index+size])
        pass

    def pagination_with_ordering_helper(self):
        hashlist1 = self.create_hashlist()
        hashlist2 = self.create_hashlist()

        after_dict = {"primary": {"cracked": 0}, "secondary": {"hashlistId": hashlist1.id}}
        after_param = b64encode(json.dumps(after_dict).encode('utf-8')).decode('utf-8')
        
        objs = Hashlist.objects.paginate(size=1, after=after_param).filter(format__nin=3).order_by('cracked').get_pagination()
        self.assertEqual(objs[0].id, hashlist2.id)

        pass

    def test_get_page(self):
        # TODO test can be randomised to get more coverage
        self.pagination_test_helper(1200, 25)
        self.pagination_test_helper(2500, 50)
        self.pagination_test_helper(20, 10)

        self.pagination_with_ordering_helper()

    def test_pagination_cursor_respects_access_groups(self):
        # A page cursor on a non-unique sort value must not return rows the user has no access to. The tie-break
        # branch of the pagination condition (same sort value, higher id) used to bypass the ACL filter.
        auth = create_restricted_user(self, {'permJwtApiKeyCreate': True, 'permHashRead': True})
        token = create_apitoken_raw(self, auth, ['permHashRead'])

        # the admin needs to be a member as well to be able to create a hashlist in the group
        group = self.create_accessgroup()
        members = [{"type": "User", "id": 1}, {"type": "User", "id": User.objects.get(name=auth[0]).id}]
        connector = AccessGroup.objects.get_conn()
        connector.authenticate()
        r = requests.post(connector._api_endpoint + f'/ui/accessgroups/{group.id}/relationships/userMembers',
                          headers={**connector._headers, 'Content-Type': 'application/json'},
                          data=json.dumps({"data": members}))
        self.assertEqual(r.status_code, 204, r.text)

        # identical hash in a visible hashlist and (created afterwards, so with a higher hashId) in a hidden one
        source_data = b64encode(b'6a204bd89f3c8348afd5c77c717a097a\n').decode('utf-8')
        visible = self.create_hashlist(extra_payload={'accessGroupId': group.id, 'sourceData': source_data})
        hidden = self.create_hashlist(extra_payload={'accessGroupId': 1, 'sourceData': source_data})
        visible_hash = Hash.objects.filter(hashlistId=visible.id)[0]
        hidden_hash = Hash.objects.filter(hashlistId=hidden.id)[0]
        self.assertLess(visible_hash.id, hidden_hash.id)

        cursor = {"primary": {"hash": visible_hash.hash}, "secondary": {"hashId": visible_hash.id}}
        after = b64encode(json.dumps(cursor).encode('utf-8')).decode('utf-8')
        response = request_with_api_token(token.token, f'/ui/hashes?sort=hash&page[size]=100&page[after]={after}')
        self.assertEqual(response.status_code, 200, response.text)
        returned_ids = [item['id'] for item in response.json()['data']]
        self.assertNotIn(hidden_hash.id, returned_ids)

    def _get_with_cursor(self, cursor, model_uri='/ui/users', sort=None):
        """GET the list endpoint of the model with the given page[after] cursor."""
        config = HashtopolisConfig()
        conn = HashtopolisConnector(model_uri, config)
        conn.authenticate()
        if not isinstance(cursor, str):
            cursor = b64encode(json.dumps(cursor).encode('utf-8')).decode('utf-8')
        params = {'page[after]': cursor}
        if sort is not None:
            params['sort'] = sort
        return requests.get(conn._api_endpoint + conn._model_uri, headers=conn._headers, params=params)

    def test_cursor_sql_injection_rejected(self):
        """Crafted cursor field names must not reach the SQL WHERE clause.

        The cursor field name is used as the column identifier of the pagination
        comparison, so a crafted key like 'userId AND (SELECT ...)' is a blind SQL
        injection: depending on the subquery the list comes back full or empty.
        """
        injection_key = 'userId AND (SELECT COUNT(*) FROM _sqlx_migrations WHERE version=1) = 1'
        response = self._get_with_cursor({"primary": {injection_key: 0}})
        self.assertEqual(response.status_code, 400, response.text)
        self.assertIn('not valid', response.json().get('title'))

    def test_cursor_private_field_rejected(self):
        """Private fields must not be usable as cursor field.

        They would leak their content character by character, and would bypass
        the protection of filter[] and sort on private fields.
        """
        for field in ('passwordHash', 'passwordSalt'):
            with self.subTest(field=field):
                response = self._get_with_cursor({"primary": {field: '$2a$10$invalid'}})
                self.assertEqual(response.status_code, 400, response.text)
                self.assertIn('not valid', response.json().get('title'))

    def test_cursor_sort_mismatch_rejected(self):
        """The primary cursor field has to be the field the request is sorted on.

        Otherwise the cursor forms an oracle on fields outside the visible
        ordering, e.g. on the email addresses of other users.
        """
        response = self._get_with_cursor({"primary": {"username": "user"}}, sort='email')
        self.assertEqual(response.status_code, 400, response.text)
        self.assertIn('does not match', response.json().get('title'))

    def test_cursor_secondary_mismatch_rejected(self):
        """The secondary cursor field has to be the primary key, like in server-generated cursors."""
        response = self._get_with_cursor({"primary": {"userId": 1}, "secondary": {"email": "user@example.com"}})
        self.assertEqual(response.status_code, 400, response.text)
        self.assertIn('does not match', response.json().get('title'))

    def test_cursor_malformed_rejected(self):
        """Malformed cursors have to be rejected instead of being interpreted loosely."""
        for cursor in (
            {},
            {"primary": {}},
            {"primary": {"userId": 1, "username": "user"}},
            {"primary": {"userId": {"nested": 1}}},
            {"primary": {"userId": None}},
            {"secondary": {"userId": 1}},
            b64encode(b'5').decode('utf-8'),
            '!!!not-base64!!!',
        ):
            with self.subTest(cursor=cursor):
                response = self._get_with_cursor(cursor)
                self.assertEqual(response.status_code, 400, response.text)
                self.assertIn('Invalid pagination cursor', response.json().get('title'))

    def test_cursor_id_alias_accepted(self):
        """'id' as primary and '_id' as secondary cursor field are remapped to the primary key."""
        response = self._get_with_cursor({"primary": {"id": 0}, "secondary": {"_id": 0}})
        self.assertEqual(response.status_code, 200, response.text)

    def test_cursor_bool_value_accepted(self):
        """Cursor values on bool-sorted fields stay valid, in both variants.

        The server exposes bool-typed fields as int 0/1, so a server-generated
        cursor carries an int. A client may also send a json bool, which has to
        work as well: a php bool is bound by PDO pgsql as '' and would fail on
        the integer column, so the value is normalized to int.
        """
        for value in (0, False):
            with self.subTest(value=value):
                response = self._get_with_cursor(
                    {"primary": {"isSmall": value}, "secondary": {"taskId": 0}},
                    model_uri='/ui/tasks',
                    sort='isSmall',
                )
                self.assertEqual(response.status_code, 200, response.text)

    def test_cursor_invalid_value_rejected(self):
        """Cursor values which do not fit the type of the sorted field are rejected."""
        for cursor, model_uri, sort in (
            ({"primary": {"isSmall": "garbage"}}, '/ui/tasks', 'isSmall'),
            ({"primary": {"userId": "garbage"}}, '/ui/users', None),
            ({"primary": {"userId": 1.5}}, '/ui/users', None),
        ):
            with self.subTest(cursor=cursor):
                response = self._get_with_cursor(cursor, model_uri=model_uri, sort=sort)
                self.assertEqual(response.status_code, 400, response.text)
                self.assertIn('Invalid pagination cursor', response.json().get('title'))
