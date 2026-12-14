import json
import json
from pathlib import Path

import requests

from hashtopolis import HashtopolisError, Notification
from utils import BaseTest, create_restricted_user


def _notification_payload(**overrides):
    payload = json.loads(Path(__file__).parent.joinpath('testfiles/notification/create_notification_001.json').read_text('UTF-8'))
    payload.update(overrides)
    return payload


class NotificationTest(BaseTest):
    model_class = Notification

    def create_test_object(self, *nargs, **kwargs):
        return self.create_notification(*nargs, **kwargs)

    @property
    def conn(self):
        return Notification.objects.get_conn()

    def test_create(self):
        model_obj = self.create_test_object()
        self._test_create(model_obj)

    def test_create_is_active_is_honored(self):
        model_obj = Notification(**_notification_payload(isActive=False))
        model_obj.save()
        self.delete_after_test(model_obj)

        obj = Notification.objects.get(pk=model_obj.id)
        self.assertFalse(obj.isActive, "isActive=false must be honored on creation")

    def test_patch(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'receiver', 'dummy-user@example.com')

    def test_patch_action(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'action', 'logError')

    def test_patch_action_same_object_type_keeps_object_id(self):
        """A notification tied to an object can only change to actions of the same object type."""
        model_obj = Notification(**_notification_payload(action='userLoginFailed', actionFilter='1'))
        model_obj.save()
        self.delete_after_test(model_obj)

        # userDeleted is a user action type as well, so the object binding is kept
        model_obj.action = 'userDeleted'
        model_obj.save()
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertEqual(obj.objectId, 1)

        # newAgent is no user action type, so the object binding cannot be kept
        model_obj.action = 'newAgent'
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertIn(e.exception.status_code, [400, 403])

    def test_patch_notification_channel(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'notification', 'Email')

    def test_patch_invalid_notification_channel(self):
        model_obj = self.create_test_object()
        model_obj.notification = 'DoesNotExist'
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertIn(e.exception.status_code, [400, 403])

    def test_patch_empty_receiver_rejected(self):
        model_obj = self.create_test_object()
        model_obj.receiver = '   '
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertIn(e.exception.status_code, [400, 403])

    def test_delete(self):
        model_obj = self.create_test_object(delete=False)
        self._test_delete(model_obj)

    def test_expandables(self):
        model_obj = self.create_test_object()
        expandables = ['user']
        self._test_expandables(model_obj, expandables)

    def test_acl(self):
        model_obj = self.create_test_object()
        self._test_acl_list(model_obj, {'permNotificationSettingRead': True})
        self._test_acl_count(model_obj, {'permNotificationSettingRead': True})

    def test_acl_get_single(self):
        """A restricted user must not be able to read a notification setting of another user."""
        model_obj = self.create_test_object()
        auth = create_restricted_user(self, {'permNotificationSettingRead': True})
        with self.assertRaises(HashtopolisError) as e:
            self.conn.get_one(model_obj.id, None, auth=auth)
        self.assertIn(e.exception.status_code, [400, 403, 404])

    def test_acl_patch(self):
        """A restricted user must not be able to update a notification setting of another user."""
        model_obj = self.create_test_object()
        auth = create_restricted_user(self, {'permNotificationSettingRead': True})
        model_obj.receiver = 'restricted-user@example.com'
        with self.assertRaises(HashtopolisError) as e:
            self.conn.patch_one(model_obj, auth=auth)
        self.assertIn(e.exception.status_code, [400, 403])

        # the change must not have been applied
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertNotEqual(obj.receiver, 'restricted-user@example.com')

    def test_acl_delete(self):
        """A restricted user must not be able to delete a notification setting of another user."""
        model_obj = self.create_test_object()
        auth = create_restricted_user(self, {'permNotificationSettingRead': True})
        with self.assertRaises(HashtopolisError) as e:
            self.conn.delete(model_obj, auth=auth)
        self.assertIn(e.exception.status_code, [400, 403])

        # the notification still exists, teardown (running as admin) removes it
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertIsNotNone(obj)

    def test_rejected_patch_is_not_partially_applied(self):
        """A PATCH with a valid and an invalid attribute must not apply the valid one."""
        model_obj = self.create_test_object()
        original_action = model_obj.action
        original_notification = model_obj.notification

        model_obj.action = 'logError'  # valid
        model_obj.notification = 'DoesNotExist'  # invalid
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertIn(e.exception.status_code, [400, 403])

        obj = Notification.objects.get(pk=model_obj.id)
        self.assertEqual(obj.action, original_action, "action must be unchanged by the rejected PATCH")
        self.assertEqual(obj.notification, original_notification)

    def test_admin_manages_all_users(self):
        """An administrator can update and delete the notification settings of other users."""
        auth = create_restricted_user(self, {'permNotificationSettingRead': True, 'permAgentRead': True})
        model_obj = Notification(**_notification_payload())
        self.conn.create(model_obj, auth=auth)

        # an administrator sees the notification settings of all users
        objs = list(Notification.objects.filter(id=model_obj.id))
        self.assertGreater(len(objs), 0, "Admin should be able to list the notification settings of all users")

        # an administrator can update the settings of another user
        model_obj.receiver = 'admin@example.com'
        model_obj.save()
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertEqual(obj.receiver, 'admin@example.com')

        # and delete them
        model_obj.delete()
        with self.assertRaises(Notification.DoesNotExist):
            Notification.objects.get(pk=model_obj.id)

    def test_admin_cannot_grant_unauthorized_action_to_other_user(self):
        """An admin must not set another user's setting to an action the owner has no permission for."""
        auth = create_restricted_user(self, {'permNotificationSettingRead': True, 'permAgentRead': True})
        # the owner may use agentError (view agents access), but not logError (server config access)
        model_obj = Notification(**_notification_payload(action='agentError'))
        self.conn.create(model_obj, auth=auth)

        # an administrator cannot subscribe the owner to an action the owner may not use
        model_obj.action = 'logError'
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertIn(e.exception.status_code, [400, 403])

        # the action was not changed
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertEqual(obj.action, 'agentError')

        # but the administrator can change it to another action the owner may use
        model_obj.action = 'ownAgentError'
        model_obj.save()
        obj = Notification.objects.get(pk=model_obj.id)
        self.assertEqual(obj.action, 'ownAgentError')

        # teardown (running as admin) removes the setting
        model_obj.delete()
        with self.assertRaises(Notification.DoesNotExist):
            Notification.objects.get(pk=model_obj.id)

    def _create_as(self, auth, action):
        """POST a notification as the given user, deleting it again (as its owner, the only one allowed to) when
        it was created."""
        connector = Notification.objects.get_conn()
        connector.authenticate(auth=auth)
        uri = connector._api_endpoint + '/ui/notifications'
        headers = {**connector._headers, 'Content-Type': 'application/json'}
        payload = {
            'data': {
                'type': 'NotificationSetting',
                'attributes': {
                    'action': action,
                    'actionFilter': 'ALL',
                    'isActive': True,
                    'notification': 'Example',
                    'receiver': 'foobar@example.org',
                },
            },
        }
        response = requests.post(uri, headers=headers, data=json.dumps(payload))
        if response.status_code == 201:
            created_id = response.json()['data']['id']
            deleted = requests.delete(f'{uri}/{created_id}', headers=connector._headers)
            self.assertEqual(204, deleted.status_code, deleted.text)
        return response

    def _create_as_admin(self, attributes):
        """POST a notification with the given attributes, return the response and delete the notification
        again when it was created."""
        connector = Notification.objects.get_conn()
        connector.authenticate()
        uri = connector._api_endpoint + '/ui/notifications'
        headers = {**connector._headers, 'Content-Type': 'application/json'}

        base = {'action': 'agentError', 'actionFilter': 'ALL', 'notification': 'Example', 'receiver': 'foobar@example.org'}
        payload = {'data': {'type': 'notificationSetting', 'attributes': {**base, **attributes}}}

        response = requests.post(uri, headers=headers, data=json.dumps(payload))

        if response.status_code == 201:
            deleted = requests.delete(f"{uri}/{response.json()['data']['id']}", headers=connector._headers)
            self.assertEqual(204, deleted.status_code, deleted.text)

        return response

    def test_is_active_is_optional_on_create(self):
        response = self._create_as_admin({})

        self.assertEqual(201, response.status_code, response.text)
        self.assertTrue(response.json()['data']['attributes']['isActive'])

    def test_is_active_is_stored_on_create(self):
        response = self._create_as_admin({'isActive': False})

        self.assertEqual(201, response.status_code, response.text)
        self.assertFalse(response.json()['data']['attributes']['isActive'])

    def test_is_active_null_on_create_means_active(self):
        """null passed the create check, but the conversion to database values used to turn it into false."""
        response = self._create_as_admin({'isActive': None})

        self.assertEqual(201, response.status_code, response.text)
        self.assertTrue(response.json()['data']['attributes']['isActive'])

    def test_action_type_needs_its_permission(self):
        """Creating a notification checks the action type's permission against the caller's token."""
        notification_perms = {
            'permNotificationSettingCreate': True,
            'permNotificationSettingRead': True,
            'permNotificationSettingDelete': True,
        }

        auth = create_restricted_user(self, notification_perms)
        response = self._create_as(auth, 'agentError')
        self.assertNotEqual(201, response.status_code, response.text)
        self.assertIn('not allowed to use this action type', response.text)

        auth = create_restricted_user(self, {**notification_perms, 'permAgentRead': True})
        response = self._create_as(auth, 'agentError')
        self.assertEqual(201, response.status_code, response.text)
