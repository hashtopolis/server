import json
import time
from pathlib import Path

from hashtopolis import Hashlist, Helper, File, HashtopolisError
from utils import BaseTest, request_with_api_token


class HashlistTest(BaseTest):
    model_class = Hashlist

    def create_test_object(self, *nargs, **kwargs):
        return self.create_hashlist(*nargs, **kwargs)

    def test_create(self):
        model_obj = self.create_test_object()
        self._test_create(model_obj)

    def test_patch(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'name')

    def test_delete(self):
        model_obj = self.create_test_object(delete=False)
        self._test_delete(model_obj)

    def test_exception(self):
        self._test_exception(self.create_test_object, file_id='002', delete=False)

    def test_expandables(self):
        model_obj = self.create_test_object()
        expandables = ['accessGroup', 'hashType', 'hashes', 'hashlists', 'tasks']
        self._test_expandables(model_obj, expandables)

    def test_task_count_includes_parent_and_archived_tasks(self):
        member = self.create_hashlist()
        untouched = self.create_hashlist()
        parent = Helper().create_superhashlist(name="Task count parent", hashlists=[member])
        self.delete_after_test(parent)
        self.create_task(parent)
        direct = self.create_task(member)
        direct.isArchived = True
        direct.save()
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})

        for hashlist, expected in [(member, 2), (parent, 1), (untouched, 0)]:
            with self.subTest(hashlist=hashlist.id):
                query = f'/ui/hashlists?filter[hashlistId__eq]={hashlist.id}&aggregate[hashlist]=taskCount'
                response = request_with_api_token(token.token, query)
                self.assertEqual(response.status_code, 200, response.text)
                body = response.json()
                self.assertEqual(len(body['data']), 1)
                self.assertEqual(body['data'][0]['attributes']['taskCount'], expected)
                self.assertNotIn('task', {item['type'] for item in body.get('included', [])})

    def test_task_count_requires_task_read(self):
        hashlist = self.create_hashlist()
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead']})
        response = request_with_api_token(token.token, f'/ui/hashlists/{hashlist.id}')
        self.assertEqual(response.status_code, 200, response.text)
        self.assertNotIn('taskCount', response.json()['data']['attributes'])

        response = request_with_api_token(
            token.token, f'/ui/hashlists/{hashlist.id}?aggregate[hashlist]=taskCount'
        )
        self.assertEqual(response.status_code, 403, response.text)

    def test_create_ignores_hashlist_aggregates(self):
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistCreate']})
        for aggregate in ('aggregate[hashlist]=taskCount', 'aggregate[hashlist]=bogus',
                          'aggregate[hashlist][]=taskCount'):
            with self.subTest(aggregate=aggregate):
                attributes = json.loads(
                    (Path(__file__).parent / 'testfiles/hashlist/create_hashlist_001.json').read_text()
                )
                attributes['name'] = f'Create with aggregate {time.time_ns()}'
                response = request_with_api_token(
                    token.token, f'/ui/hashlists?{aggregate}', method='POST',
                    payload={'data': {'type': 'hashlist', 'attributes': attributes}},
                )

                hashlist = Hashlist.objects.get(name=attributes['name'])
                self.delete_after_test(hashlist)
                self.assertEqual(response.status_code, 201, response.text)
                self.assertEqual(response.json()['data']['id'], hashlist.id)
                self.assertNotIn('taskCount', response.json()['data']['attributes'])

    def test_patch_ignores_hashlist_aggregates(self):
        hashlist = self.create_hashlist()
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistUpdate']})
        for index, aggregate in enumerate(('aggregate[hashlist]=taskCount', 'aggregate[hashlist]=bogus',
                                           'aggregate[hashlist][]=taskCount')):
            with self.subTest(aggregate=aggregate):
                name = f'Updated with aggregate {index}'
                response = request_with_api_token(
                    token.token, f'/ui/hashlists/{hashlist.id}?{aggregate}', method='PATCH',
                    payload={'data': {'type': 'hashlist', 'id': hashlist.id, 'attributes': {'name': name}}},
                )

                self.assertEqual(Hashlist.objects.get(pk=hashlist.id).name, name)
                self.assertEqual(response.status_code, 200, response.text)
                self.assertNotIn('taskCount', response.json()['data']['attributes'])

    def test_task_count_on_included_hashlists(self):
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist)
        self.create_task(hashlist)
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})
        for path in [f'/ui/tasks/{task.id}', f'/ui/tasks?filter[taskId__eq]={task.id}']:
            with self.subTest(path=path):
                separator = '&' if '?' in path else '?'
                response = request_with_api_token(
                    token.token, path + separator + 'include=hashlist&aggregate[hashlist]=taskCount'
                    '&aggregate[task]=totalNumberOfChunks',
                )
                self.assertEqual(response.status_code, 200, response.text)
                body = response.json()
                task_resource = body['data'][0] if isinstance(body['data'], list) else body['data']
                self.assertEqual(task_resource['attributes']['totalNumberOfChunks'], 0)
                self.assertEqual(len(body['included']), 1)
                self.assertEqual(body['included'][0]['id'], hashlist.id)
                self.assertEqual(body['included'][0]['attributes']['taskCount'], 2)

    def test_task_count_on_included_members(self):
        member = self.create_hashlist()
        parent = Helper().create_superhashlist(name='Aggregate included members', hashlists=[member])
        self.delete_after_test(parent)
        self.create_task(member)
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})
        response = request_with_api_token(
            token.token, f'/ui/hashlists/{parent.id}?include=hashlists&aggregate[hashlist]=taskCount'
        )
        self.assertEqual(response.status_code, 200, response.text)
        body = response.json()
        self.assertEqual(body['data']['attributes']['taskCount'], 0)
        self.assertEqual(len(body['included']), 1)
        self.assertEqual(body['included'][0]['id'], member.id)
        self.assertEqual(body['included'][0]['attributes']['taskCount'], 1)

    def test_task_count_on_related_hashlists(self):
        member = self.create_hashlist()
        parent = Helper().create_superhashlist(name='Aggregate related members', hashlists=[member])
        self.delete_after_test(parent)
        task = self.create_task(member)
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})
        for path in (f'/ui/tasks/{task.id}/hashlist', f'/ui/hashlists/{parent.id}/hashlists'):
            with self.subTest(path=path):
                response = request_with_api_token(token.token, path + '?aggregate[hashlist]=taskCount')
                self.assertEqual(response.status_code, 200, response.text)
                data = response.json()['data']
                resource = data[0] if isinstance(data, list) else data
                self.assertEqual(resource['id'], member.id)
                self.assertEqual(resource['attributes']['taskCount'], 1)

    def test_helper_response_ignores_hashlist_aggregates(self):
        member = self.create_hashlist()
        token = self.create_apitoken(extra_payload={'scopes': [
            'permHashlistCreate', 'permHashlistRead', 'permHashlistHashlistCreate',
        ]})
        for aggregate in ('aggregate[hashlist]=taskCount', 'aggregate[hashlist]=bogus',
                          'aggregate[hashlist][]=taskCount'):
            with self.subTest(aggregate=aggregate):
                name = f'Helper with aggregate {time.time_ns()}'
                response = request_with_api_token(
                    token.token, f'/helper/createSuperHashlist?include=hashlists&{aggregate}',
                    method='POST', payload={'hashlistIds': [member.id], 'name': name},
                )
                parent = Hashlist.objects.get(name=name)
                self.delete_after_test(parent)
                self.assertEqual(response.status_code, 200, response.text)
                body = response.json()
                self.assertEqual(body['data']['id'], parent.id)
                self.assertNotIn('taskCount', body['data']['attributes'])
                self.assertEqual(body['included'][0]['id'], member.id)
                self.assertNotIn('taskCount', body['included'][0]['attributes'])

    def test_task_count_include_permission_errors_are_independent_of_rows(self):
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist)
        token = self.create_apitoken(extra_payload={'scopes': ['permTaskWrapperRead', 'permHashlistRead']})
        detail = f'/ui/taskwrappers/{task.taskWrapperId}?include=hashlist,accessGroup'
        empty = '/ui/taskwrappers?filter[taskWrapperId__eq]=0&include=hashlist,accessGroup'

        for path in (detail, empty):
            with self.subTest(path=path):
                plain = request_with_api_token(token.token, path)
                self.assertEqual(plain.status_code, 200, plain.text)
                response = request_with_api_token(token.token, path + '&aggregate[hashlist]=taskCount')
                self.assertEqual(response.status_code, 200, response.text)
                body = response.json()
                self.assertEqual(body['data'], plain.json()['data'])
                self.assertEqual(body.get('included'), plain.json().get('included'))
                errors = body['meta']['Include errors']
                self.assertEqual(errors[:-1], plain.json()['meta']['Include errors'])
                self.assertIn('permTaskRead', errors[-1])

        response = request_with_api_token(
            token.token, '/ui/taskwrappers?filter[taskWrapperId__eq]=0&aggregate[hashlist]=taskCount'
        )
        self.assertEqual(response.status_code, 200, response.text)
        self.assertEqual(response.json()['meta']['Include errors'], [])

        response = request_with_api_token(
            token.token, '/ui/hashlists?filter[hashlistId__eq]=0&aggregate[hashlist]=taskCount'
        )
        self.assertEqual(response.status_code, 403, response.text)
        self.assertIn('permTaskRead', response.text)

    def test_malformed_hashlist_aggregates_on_reads_return_bad_request(self):
        hashlist = self.create_hashlist()
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})
        for aggregate in ('aggregate[hashlist]=bogus', 'aggregate[hashlist][]=taskCount'):
            with self.subTest(aggregate=aggregate):
                response = request_with_api_token(token.token, f'/ui/hashlists/{hashlist.id}?{aggregate}')
                self.assertEqual(response.status_code, 400, response.text)

    def test_task_count_preserves_include_permission_errors(self):
        hashlist = self.create_hashlist()
        token = self.create_apitoken(extra_payload={'scopes': ['permHashlistRead', 'permTaskRead']})
        path = f'/ui/hashlists/{hashlist.id}?include=accessGroup'
        response = request_with_api_token(token.token, path)
        self.assertEqual(response.status_code, 200, response.text)
        errors = response.json()['meta']['Include errors']
        self.assertIn('permAccessGroupRead', errors[0])

        response = request_with_api_token(token.token, path + '&aggregate[hashlist]=taskCount')
        self.assertEqual(response.status_code, 200, response.text)
        body = response.json()
        self.assertEqual(body['meta']['Include errors'], errors)
        self.assertFalse(body.get('included'))
        self.assertEqual(body['data']['attributes']['taskCount'], 0)

    def test_filter_archived(self):
        model_obj = self.create_test_object()

        obj = Hashlist.objects.get(hashlistId=model_obj.id, isArchived=False)
        self.assertEqual(obj.id, model_obj.id)

    def test_create_alternative_hashtype(self):
        model_obj = self.create_test_object(file_id='003')
        self._test_create(model_obj)

    def test_export_cracked_hashes(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5:test123"

        helper = Helper()
        helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        file = helper.export_cracked_hashes(model_obj)

        obj = File.objects.get(fileId=file.id)
        self.assertEqual(int(file.id), obj.id)
        self.assertIn('Pre-cracked_', obj.filename)

        self.delete_after_test(obj)

    def test_export_cracked_hashes_no_cracked(self):
        model_obj = self.create_test_object(file_id='001')

        helper = Helper()

        with self.assertRaises(HashtopolisError) as e:
            helper.export_cracked_hashes(model_obj)

        self.assertEqual(e.exception.status_code, 400)

    def test_export_left_hashes(self):
        model_obj = self.create_test_object(file_id='001')

        helper = Helper()
        file = helper.export_left_hashes(model_obj)

        obj = File.objects.get(fileId=file.id)
        self.assertEqual(int(file.id), obj.id)
        self.assertIn('Leftlist_', obj.filename)

        self.delete_after_test(obj)

    def test_export_left_hashes_no_hashes_left(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5:test123"

        helper = Helper()
        helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        with self.assertRaises(HashtopolisError) as e:
            helper.export_left_hashes(model_obj)

        self.assertEqual(e.exception.status_code, 400)

    def test_export_wordlist(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5:test123"

        helper = Helper()
        helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        file = helper.export_wordlist(model_obj)

        obj = File.objects.get(fileId=file.id)
        self.assertEqual(int(file.id), obj.id)
        self.assertIn('Wordlist_', obj.filename)

        self.delete_after_test(obj)

    def test_export_wordlist_no_cracked(self):
        model_obj = self.create_test_object(file_id='001')

        helper = Helper()

        with self.assertRaises(HashtopolisError) as e:
            helper.export_wordlist(model_obj)

        self.assertEqual(e.exception.status_code, 400)

    def test_import_cracked_hashes(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5:test123"

        helper = Helper()
        result = helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        self.assertEqual(result['totalLines'], 1)
        self.assertEqual(result['newCracked'], 1)

        obj = Hashlist.objects.get(hashlistId=model_obj.id)
        self.assertEqual(obj.cracked, 1)

    def test_import_cracked_hashes_invalid(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5__test123"

        helper = Helper()
        result = helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        self.assertEqual(result['totalLines'], 1)
        self.assertEqual(result['invalid'], 1)

        obj = Hashlist.objects.get(hashlistId=model_obj.id)
        self.assertEqual(obj.cracked, 0)

    def test_import_cracked_hashes_notfound(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "ffffffffffffffffffffffffffffffff:test123"

        helper = Helper()
        result = helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        self.assertEqual(result['totalLines'], 1)
        self.assertEqual(result['notFound'], 1)

        obj = Hashlist.objects.get(hashlistId=model_obj.id)
        self.assertEqual(obj.cracked, 0)

    def test_import_cracked_hashes_already_cracked(self):
        model_obj = self.create_test_object(file_id='001')

        cracked = "cc03e747a6afbbcbf8be7668acfebee5:test123"

        helper = Helper()
        helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        result = helper.import_cracked_hashes(model_obj, 'paste', cracked, ':', 0)

        self.assertEqual(result['totalLines'], 1)
        self.assertEqual(result['alreadyCracked'], 1)

        obj = Hashlist.objects.get(hashlistId=model_obj.id)
        self.assertEqual(obj.cracked, 1)

    def test_helper_create_superhashlist(self):
        hashlists = [self.create_test_object() for _ in range(2)]

        helper = Helper()
        hashlist = helper.create_superhashlist(name="Testing 123", hashlists=hashlists)
        self.delete_after_test(hashlist)

        # Ensure is created as superhashlist
        self.assertEqual(hashlist.format, 3)

        # Validate if created with provided hashlists
        obj = Hashlist.objects.prefetch_related('hashlists').get(pk=hashlist.id)
        self.assertListEqual(hashlists, obj.hashlists_set)

    def test_delete_member_hashlist_with_zero_cracked_in_superhashlist(self):
        member_to_delete = self.create_test_object(file_id='001', delete=False)
        remaining_member = self.create_test_object(file_id='001')

        helper = Helper()
        superhashlist = helper.create_superhashlist(
            name="Delete Regression Superhashlist",
            hashlists=[member_to_delete, remaining_member],
        )
        self.delete_after_test(superhashlist)

        # Regression check: deleting a member with zero cracked entries must not fail.
        member_to_delete.delete()

        with self.assertRaises(Hashlist.DoesNotExist):
            _ = Hashlist.objects.get(pk=member_to_delete.id)

        updated_superhashlist = Hashlist.objects.prefetch_related('hashlists').get(pk=superhashlist.id)
        member_ids = [member.id for member in updated_superhashlist.hashlists_set]
        self.assertNotIn(member_to_delete.id, member_ids)
        self.assertIn(remaining_member.id, member_ids)

    def test_bulk_archive(self):
        hashlists = [self.create_test_object() for i in range(5)]
        active_attributes = [True for i in range(5)]
        Hashlist.objects.patch_many(hashlists, active_attributes, "isArchived")

    def test_bulk_delete(self):
        hashlists = [self.create_test_object(delete=False) for i in range(5)]
        Hashlist.objects.delete_many(hashlists)

    def test_acl(self):
        model_obj = self.create_test_object()
        self._test_acl_list(model_obj, {'permHashlistRead': True})
        self._test_acl_count(model_obj, {'permHashlistRead': True})
