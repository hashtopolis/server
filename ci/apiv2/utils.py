import abc
import base64
import datetime
from http.server import BaseHTTPRequestHandler, HTTPServer
from io import BytesIO
import json
from pathlib import Path
import requests
import subprocess
import tempfile
import threading
import time
import unittest
import zipfile

import confidence

from hashtopolis import Model
from hashtopolis import AccessGroup
from hashtopolis import Helper
from hashtopolis import Agent
from hashtopolis import AgentAssignment
from hashtopolis import AgentBinary
from hashtopolis import Cracker
from hashtopolis import CrackerType
from hashtopolis import File
from hashtopolis import FileImport
from hashtopolis import GlobalPermissionGroup
from hashtopolis import Hashlist
from hashtopolis import HashtopolisError
from hashtopolis import HashType
from hashtopolis import HealthCheck
from hashtopolis import Notification
from hashtopolis import Preprocessor
from hashtopolis import Pretask
from hashtopolis import Supertask
from hashtopolis import Task
from hashtopolis import User
from hashtopolis import Voucher

from hashtopolis_agent import DummyAgent

class ApiToken(Model, uri="/ui/apiTokens"):
    def delete(obj):
        pass  # we override the delete function for the tests as tokens cannot be deleted, but the teardown always calls delete after a test


class BackgroundJob(Model, uri="/ui/backgroundJobs"):
    pass  # background jobs are read-only via API, but queued or finished jobs can be deleted


def get_test_config():
    load_order = (str(Path(__file__).parent.joinpath('{name}-defaults{suffix}')),) \
                 + confidence.DEFAULT_LOAD_ORDER
    return confidence.load_name('hashtopolis-test', load_order=load_order)


def get_hashtopolis_uri():
    return get_test_config()['hashtopolis_uri']


def get_bearer_token():
    """Request an apiv2 JWT with the test credentials, for raw requests."""
    cfg = get_test_config()
    r = requests.post(f"{cfg['hashtopolis_uri']}/api/v2/auth/token",
                      auth=(cfg['username'], cfg['password']))
    return json.loads(r.text)['token']


# magic bytes every valid 7z archive starts with
SEVEN_ZIP_MAGIC = b'\x37\x7A\xBC\xAF\x27\x1C'

# archive content served by the shared test server for download-url cracker
# creations, the server downloads a local copy of it on creation
CRACKER_URL_ARCHIVE_CONTENT = SEVEN_ZIP_MAGIC + b'cracker-download-url-archive'


class _CrackerArchiveHandler(BaseHTTPRequestHandler):
    def do_GET(self):
        self.send_response(200)
        self.send_header('Content-Type', 'application/x-7z-compressed')
        self.send_header('Content-Length', str(len(CRACKER_URL_ARCHIVE_CONTENT)))
        self.end_headers()
        self.wfile.write(CRACKER_URL_ARCHIVE_CONTENT)

    def log_message(self, format, *args):
        pass


_cracker_archive_server = None


def get_cracker_archive_url():
    """Url of a shared local http server which serves a valid 7z archive.

    Cracker binaries created with a download url need a url which really
    serves an archive, the server downloads a local copy from it on creation.
    The server is started lazily and kept alive for the whole test run, the
    hashtopolis server can reach it because the tests run in the same
    container/network namespace.
    """
    global _cracker_archive_server
    if _cracker_archive_server is None:
        server = HTTPServer(('127.0.0.1', 0), _CrackerArchiveHandler)
        threading.Thread(target=server.serve_forever, daemon=True).start()
        _cracker_archive_server = server
    return f'http://127.0.0.1:{_cracker_archive_server.server_address[1]}/cracker.7z'


def _do_create_obj_from_file(model_class, file_prefix, extra_payload={}, **kwargs):
    file_id = kwargs.get('file_id') or '001'
    p = Path(__file__).parent.joinpath(f'testfiles/{model_class.__name__.lower()}/{file_prefix}_{file_id}.json')
    payload = json.loads(p.read_text('UTF-8'))
    final_payload = {**payload, **extra_payload}
    obj = model_class(**final_payload)
    obj.save()
    return obj


def do_create_dummy_agent():
    stamp = datetime.datetime.now().isoformat()
    voucher = do_create_voucher()

    dummy_agent = DummyAgent()
    dummy_agent.register(voucher=voucher.voucher, name=f'test-agent-{stamp}')
    dummy_agent.login()

    # Add some dummy GPUs
    dummy_agent.update_information()

    # Validate automatically deleted when an test-agent claims the voucher
    assert list(Voucher.objects.filter(id=voucher.id)) == []

    agent = Agent.objects.get(agentName=dummy_agent.name)
    return (dummy_agent, agent)


def do_create_agent():
    return do_create_dummy_agent()[1]


def do_create_agent_with_task(gpu_temperatures=None, gpu_utilisations=None,
                              cpu_utilisations=None, **kwargs):
    dummy_agent, agent = do_create_dummy_agent()
    hashlist = do_create_hashlist()
    task = do_create_task(hashlist=hashlist)
    # Assign agent to task created
    _ = do_create_agentassignent(agent, task)

    # agent: Retrieve required Task
    dummy_agent.get_task()
    dummy_agent.get_hashlist()
    # agent: Send benchmark information (the keyspace is known, the server calculated it)
    dummy_agent.get_chunk()
    dummy_agent.send_benchmark()
    # agent: Send progress information
    dummy_agent.get_chunk()

    dummy_agent.send_process(progress=50, gpu_temperatures=gpu_temperatures,
                             gpu_utilisations=gpu_utilisations,
                             cpu_utilisations=cpu_utilisations)

    return dict(dummy_agent=dummy_agent, agent=agent, hashlist=hashlist, task=task)


def do_create_agentassignent(agent, task, benchmark='0'):
    return AgentAssignment(agentId=agent.id, taskId=task.id, benchmark=benchmark).save()


def do_create_agentbinary(**kwargs):
    return _do_create_obj_from_file(AgentBinary, 'create_agentbinary', **kwargs)


def do_create_apitoken(extra_payload={}, **kwargs):
    now = int(time.time())
    extra_payload = dict(extra_payload or {})
    extra_payload.setdefault('startValid', now)
    extra_payload.setdefault('endValid', now + 3600)
    extra_payload.setdefault('tokenName', 'pytest-token')
    extra_payload.setdefault('isRevoked', False)
    return _do_create_obj_from_file(ApiToken, 'create_apitoken', extra_payload, **kwargs)


def create_apitoken_raw(test, auth, scopes):
    """POST /ui/apiTokens as the given user and register the result for cleanup."""
    connector = ApiToken.objects.get_conn()
    connector.authenticate(auth=auth)
    uri = connector._api_endpoint + '/ui/apiTokens'
    headers = {**connector._headers, 'Content-Type': 'application/json'}
    now = int(time.time())
    payload = {
        'data': {
            'attributes': {
                'scopes': scopes,
                'startValid': now,
                'endValid': now + 3600,
                'tokenName': 'pytest-token',
                'isRevoked': False,
            },
            'type': 'ApiToken',
        },
    }
    response = requests.post(uri, headers=headers, data=json.dumps(payload))
    assert response.status_code == 201, f"Failed to create apitoken: status={response.status_code} body={response.text}"
    token = ApiToken(**response.json()['data'])
    test.delete_after_test(token)
    return token


def request_with_api_token(token, path, method='GET', payload=None, headers=None):
    connector = ApiToken.objects.get_conn()
    uri = connector._api_endpoint + path
    final_headers = {
        'Authorization': f'Bearer {token}',
    }
    if payload is not None:
        final_headers['Content-Type'] = 'application/json'
    if headers:
        final_headers.update(headers)

    data = json.dumps(payload) if payload is not None else None
    return requests.request(method, uri, headers=final_headers, data=data)


def do_create_accessgroup(**kwargs):
    return _do_create_obj_from_file(AccessGroup, 'create_accessgroup', **kwargs)


def do_create_cracker(**kwargs):
    extra_payload = dict(kwargs.pop('extra_payload', None) or {})
    # the server downloads a local copy of the archive on creation, so the
    # download url has to serve a real archive unless the test provides its own
    extra_payload.setdefault('downloadUrl', get_cracker_archive_url())
    return _do_create_obj_from_file(Cracker, 'create_cracker', extra_payload, **kwargs)


def do_create_local_cracker(source_type='inline', source_data=None,
                            content=SEVEN_ZIP_MAGIC + b'local-cracker-test',
                            extra_payload={}, **kwargs):
    """Create a cracker binary by uploading an archive instead of providing a url.

    source_data defaults to the base64 encoded content for source_type 'inline'.
    For 'import' it is the filename of a file in the import directory (e.g. one
    uploaded with FileImport.do_upload), for 'url' a http/https url.
    """
    if source_data is None:
        source_data = base64.b64encode(content).decode()
    payload = json.loads(
        Path(__file__).parent.joinpath('testfiles/cracker/create_cracker_001.json').read_text('UTF-8'))
    # the download url is generated by the server when the archive is uploaded
    del payload['downloadUrl']
    final_payload = {**payload, **extra_payload,
                     'sourceType': source_type, 'sourceData': source_data}
    obj = Cracker(**final_payload)
    obj.save()
    return obj


def do_create_crackertype(**kwargs):
    return _do_create_obj_from_file(CrackerType, 'create_crackertype', **kwargs)


def do_create_file(content='12345678\n123456\nprincess\n'.encode('utf-8'), extra_payload={}, **kwargs):
    stamp = datetime.datetime.now().isoformat()
    fname_base = kwargs.get('filename', f'test-{stamp}.txt')

    file_import = FileImport()
    if kwargs.get('compress', False):
        with tempfile.NamedTemporaryFile() as fh:
            with zipfile.ZipFile(fh.name, mode='w') as myzip:
                myzip.writestr(fname_base, content)
            fh.seek(0)
            filename = f'{fname_base}.zip'
            content_final = fh.read()
    else:
        filename = f'{fname_base}'
        content_final = content

    file_import.do_upload(filename, BytesIO(content_final))

    extra_payload['sourceData'] = filename
    extra_payload['filename'] = filename
    return _do_create_obj_from_file(File, 'create_file', extra_payload, **kwargs)


def do_create_globalpermissiongroup(permissions={'permHashlistRead': True}, **kwargs):
    stamp = int(time.time() * 1000)
    payload = dict(
        name=f'group-{stamp}',
        permissions=permissions,
    )
    obj = GlobalPermissionGroup(**payload)
    obj.save()
    return obj


def do_create_hashlist(**kwargs):
    return _do_create_obj_from_file(Hashlist, 'create_hashlist', **kwargs)


def do_create_hashtype(**kwargs):
    return _do_create_obj_from_file(HashType, 'create_hashtype', **kwargs)


def do_create_healthcheck(**kwargs):
    return _do_create_obj_from_file(HealthCheck, 'create_healthcheck', **kwargs)


def do_create_notification(**kwargs):
    return _do_create_obj_from_file(Notification, 'create_notification', **kwargs)


def do_create_preprocessor(**kwargs):
    return _do_create_obj_from_file(Preprocessor, 'create_preprocessor', **kwargs)


def do_create_pretask(files=[], extra_payload={}, **kwargs):
    extra_payload['files'] = [file.id for file in files]
    return _do_create_obj_from_file(Pretask, 'create_pretask', extra_payload, **kwargs)


def do_create_supertask(pretasks=[], extra_payload={}, **kwargs):
    extra_payload['pretasks'] = [pretask.id for pretask in pretasks]
    return _do_create_obj_from_file(Supertask, 'create_supertask', extra_payload, **kwargs)


# Keyspace the test tasks get by default, see do_create_task()
DEFAULT_TASK_KEYSPACE = 56800

SERVER_DOCUMENT_ROOT = '/var/www/html/src'
CRON_RUNNER = SERVER_DOCUMENT_ROOT + '/inc/cron.php'


def run_background_job_runner():
    """Run the background job runner of the server once, draining all pending jobs."""
    result = subprocess.run(
        ['php', '-d', 'xdebug.mode=off', '-f', CRON_RUNNER],
        capture_output=True,
        text=True,
    )
    assert result.returncode == 0, f"Background job runner failed: {result.stderr}"


def set_task_keyspace(task_id, keyspace):
    """Store the keyspace of a task directly on the server.

    The keyspace of a task is calculated by the server in a background job, agents only get tasks
    whose keyspace is known. Running the real calculation needs a cracker binary which can handle the
    attack command of the task, so tests which only need a task agents can work on set a known
    keyspace directly instead, the way the finished job would. Like the background job runner, this
    runs on the server itself.
    """
    code = (
        "require '" + SERVER_DOCUMENT_ROOT + "/../vendor/autoload.php';"
        "require '" + SERVER_DOCUMENT_ROOT + "/inc/startup/include.php';"
        "$f = Hashtopolis\\dba\\Factory::getTaskFactory();"
        "$t = $f->get((int)$argv[1]);"
        "if ($t === null) { fwrite(STDERR, 'no such task'); exit(1); }"
        "$f->set($t, Hashtopolis\\dba\\models\\Task::KEYSPACE, (int)$argv[2]);"
    )
    result = subprocess.run(
        ['php', '-d', 'xdebug.mode=off', '-r', code, '--', str(task_id), str(keyspace)],
        capture_output=True,
        text=True,
    )
    assert result.returncode == 0, f"Setting the keyspace of task {task_id} failed: {result.stderr}"


def do_create_task(hashlist, extra_payload={}, keyspace=DEFAULT_TASK_KEYSPACE, **kwargs):
    """Create a task from a test file.

    The server enqueues the calculation of the keyspace of a new task, agents do not get the task
    before it is known. Unless ``keyspace`` is ``None``, the task gets the given keyspace right away
    (see set_task_keyspace()), so it is ready for agents; pass ``keyspace=None`` to keep the task in
    the state right after its creation.
    """
    extra_payload['hashlistId'] = int(hashlist.id)
    task = _do_create_obj_from_file(Task, 'create_task', extra_payload, **kwargs)
    if keyspace is None:
        return task
    set_task_keyspace(task.id, keyspace)
    return Task.objects.get(id=task.id)


def do_create_user(global_permission_group_id=1):
    stamp = int(time.time() * 1000)
    payload = dict(
        name=f'test-{stamp}',
        email='test@example.com',
        globalPermissionGroupId=global_permission_group_id,
        isValid=True,
        sessionLifetime=7200,
    )
    obj = User(**payload)
    obj.save()
    return obj


def do_create_voucher():
    stamp = int(time.time() * 1000)
    return Voucher(voucher=f'dummy-test-{stamp}').save()


def create_restricted_user(base_test, permissions):
    """Create a non-admin user with the given permissions and no access groups, then log in as them."""
    password = 'acl-test-pass-123!'
    group = do_create_globalpermissiongroup(permissions=permissions)
    base_test.delete_after_test(group)
    user = do_create_user(global_permission_group_id=group.id)
    base_test.delete_after_test(user)
    Helper().set_user_password(user, password)

    # New users are auto-added to the default access group (ID 1). Remove the user so
    # they have no access group membership, which is required for ACL tests to be meaningful.
    connector = AccessGroup.objects.get_conn()
    connector.authenticate()
    uri = connector._api_endpoint + '/ui/accessgroups/1/relationships/userMembers'
    headers = {**connector._headers, 'Content-Type': 'application/json'}
    payload = {"data": [{"type": "User", "id": user.id}]}
    r = requests.delete(uri, headers=headers, data=json.dumps(payload))
    assert r.status_code == 204, \
        f"Failed to remove user from default access group: status={r.status_code} body={r.text}"

    return (user.name, password)

def find_stale_test_objects():
    # Order matters, for example a Task needs to be removed before Hashlist can be removed
    # Note: we are not removing default database objects
    test_objs = []
    test_objs.extend(HashType.objects.filter(hashTypeId=98765))
    test_objs.extend(HashType.objects.filter(hashTypeId__gte=90000, hashTypeId__lte=91000))
    test_objs.extend(AccessGroup.objects.filter(groupName="Testing Group"))
    test_objs.extend(Notification.objects.all())
    test_objs.extend(HealthCheck.objects.all())
    test_objs.extend(Agent.objects.all())
    test_objs.extend(Voucher.objects.all())
    test_objs.extend(Supertask.objects.all())
    test_objs.extend(Task.objects.all())
    test_objs.extend(Pretask.objects.all())
    test_objs.extend(Hashlist.objects.all())
    test_objs.extend(File.objects.all())
    # Background jobs enqueued by the system (e.g. the scan of the seeded hashcat
    # binary which the migration queues) are server data, only jobs triggered by
    # a user are test objects which the tests have to clean up
    test_objs.extend(job for job in BackgroundJob.objects.all() if job.userId is not None)
    test_objs.extend(User.objects.filter(id__gt=1))
    test_objs.extend(GlobalPermissionGroup.objects.filter(id__gt=1))
    test_objs.extend(Cracker.objects.filter(id__gt=1))
    test_objs.extend(CrackerType.objects.filter(id__gt=1))
    return test_objs


class TestBase(unittest.TestCase, abc.ABC):
    @abc.abstractmethod
    def getBaseURI(self):
        pass

    def getURI(self, obj_id=None):
        if obj_id is None:
            # Base object
            return self._uri
        elif type(obj_id) is dict and '_self' in obj_id:
            # Identification by Uniform URI indentification (_self)
            return self._cfg['hashtopolis_uri'] + obj_id['_self']
        elif type(obj_id) is int:
            # Identification by ID
            return f'{self._uri}/{obj_id}'
        else:
            # Identification by Uniform URI (string)
            return self._cfg['hashtopolis_uri'] + obj_id

    @classmethod
    def setUpClass(cls):
        # Request access TOKEN, used throughout the test
        cls._cfg = get_test_config()
        cls._api_endpoint = cls._cfg['hashtopolis_uri'] + '/api/v2'
        cls._uri = cls._api_endpoint + cls.getBaseURI(cls)

        auth_uri = cls._api_endpoint + '/auth/token'
        auth = (cls._cfg['username'], cls._cfg['password'])
        r = requests.post(auth_uri, auth=auth)

        cls._token = r.json()['token']
        cls._token_expires = r.json()['expires']

        cls._headers = {
            'Authorization': 'Bearer ' + cls._token,
            'Content-Type': 'application/json'
        }


class BaseTest(unittest.TestCase):
    @classmethod
    def setUp(cls):
        cls.obj_heap = []

    def _create_test_object(self, model_create_func, *nargs, delete=True, **kwargs):
        model_obj = model_create_func(*nargs, **kwargs)
        if delete:
            self.delete_after_test(model_obj)
        self.assertIsNotNone(model_obj)
        return model_obj

    def create_test_object(self, *nargs, **kwargs):
        raise NotImplementedError("Implement class specific create_test_object mapping function")

    def create_apitoken(self, **kwargs):
        return self._create_test_object(do_create_apitoken, **kwargs)

    def create_accessgroup(self, **kwargs):
        return self._create_test_object(do_create_accessgroup, **kwargs)

    def create_agent(self, **kwargs):
        return self._create_test_object(do_create_agent, **kwargs)

    def create_agentbinary(self, **kwargs):
        return self._create_test_object(do_create_agentbinary, **kwargs)

    def create_agentassignment(self, **kwargs):
        agent = self.create_agent()
        hashlist = self.create_hashlist()
        task = self.create_task(hashlist)
        return self._create_test_object(do_create_agentassignent, agent, task, **kwargs)

    def create_cracker(self, **kwargs):
        return self._create_test_object(do_create_cracker, **kwargs)

    def create_local_cracker(self, **kwargs):
        return self._create_test_object(do_create_local_cracker, **kwargs)

    def create_crackertype(self, **kwargs):
        return self._create_test_object(do_create_crackertype, **kwargs)

    def create_agent_with_task(self, *nargs, **kwargs):
        retval = do_create_agent_with_task(*nargs, **kwargs)
        self.assertEqual(retval['dummy_agent'].task['hashlistId'], retval['hashlist'].id,
                         "Hashlist created is not being working on by agent!")

        if kwargs.get('delete', True):
            self.delete_after_test(retval['agent'])
            self.delete_after_test(retval['hashlist'])
            self.delete_after_test(retval['task'])
        return retval

    def create_file(self, **kwargs):
        return self._create_test_object(do_create_file, **kwargs)

    def create_globalpermissiongroup(self, **kwargs):
        return self._create_test_object(do_create_globalpermissiongroup, **kwargs)

    def create_healthcheck(self, **kwargs):
        return self._create_test_object(do_create_healthcheck, **kwargs)

    def create_hashlist(self, **kwargs):
        return self._create_test_object(do_create_hashlist, **kwargs)

    def create_hashtype(self, **kwargs):
        return self._create_test_object(do_create_hashtype, **kwargs)

    def create_notification(self, **kwargs):
        return self._create_test_object(do_create_notification, **kwargs)

    def create_preprocessor(self, **kwargs):
        return self._create_test_object(do_create_preprocessor, **kwargs)

    def create_pretask(self, **kwargs):
        return self._create_test_object(do_create_pretask, **kwargs)

    def create_supertask(self, pretasks, **kwargs):
        return self._create_test_object(do_create_supertask, pretasks, **kwargs)

    def create_task(self, hashlist, **kwargs):
        return self._create_test_object(do_create_task, hashlist, **kwargs)

    def create_user(self, **kwargs):
        return self._create_test_object(do_create_user, **kwargs)

    def create_voucher(self, **kwargs):
        return self._create_test_object(do_create_voucher, **kwargs)

    def _test_create(self, model_obj):
        """ Generic test worker to CREATE object"""
        # Retrieve object via created ID and check if exists
        obj = self.model_class.objects.get(pk=model_obj.id)
        self.assertIsNotNone(obj)

    def _test_delete(self, model_obj):
        """ Generic test worker to DELETE object"""
        # Retrieve object via created ID and check if exists
        obj = self.model_class.objects.get(pk=model_obj.id)
        self.assertIsNotNone(obj)

        # DELETE object
        model_obj.delete()

        # Check if object is deleted
        with self.assertRaises(self.model_class.DoesNotExist):
            _ = self.model_class.objects.get(pk=model_obj.id)

    def _test_expandables(self, model_obj, expandables):
        """ Generic test worker to test expandables"""
        # Retrieve object expanded and check if exists
        obj = self.model_class.objects.prefetch_related(*expandables).get(pk=model_obj.id)
        self.assertIsNotNone(obj)
        for expandable in expandables:
            self.assertTrue(hasattr(obj, expandable) or hasattr(obj, f"{expandable}_set"),
                            f"Expand attribute '{expandable}' not found in model")

    def _test_exception(self, func_create, *args, **kwargs):
        with self.assertRaises(HashtopolisError) as e:
            _ = func_create(*args, **kwargs)
        self.assertIn(e.exception.status_code,  [403, 500, 400])
        # checks len of both old and new exceptions style, TODO: old can be removed when ervything has been refactored.
        self.assertTrue(len(e.exception.exception_details) >= 1 or len(e.exception.title) >= 1)

    def _test_acl_list(self, model_obj, permissions):
        """Test that a restricted user (with no access groups) cannot see the object in list results."""
        auth = create_restricted_user(self, permissions)
        objs = list(self.model_class.objects.filter(id=model_obj.id).authenticate(auth))
        self.assertEqual(len(objs), 0, "Restricted user should not see this object in list results")
        objs = list(self.model_class.objects.filter(id=model_obj.id))
        self.assertGreater(len(objs), 0, "Admin user should see this object in list results")

    def _test_acl_count(self, model_obj, permissions):
        """Test that a restricted user (with no access groups) does not see the object in count results.

        The restricted user has no access group membership at all, so every ACL-restricted
        model must report zero for them, both in `count` and in the unfiltered `total_count`.
        """
        auth = create_restricted_user(self, permissions)
        conn = self.model_class.objects.get_conn()

        restricted = conn.count(filter={}, extra_params={'include_total': 'true'}, auth=auth)
        self.assertEqual(restricted['count'], 0,
                         "Restricted user should not count objects outside their access groups")
        self.assertEqual(restricted['total_count'], 0,
                         "Restricted user's total_count should not include objects outside their access groups")

        # NOTE: must run after the restricted call, this resets the connector back to the admin token
        admin = conn.count(filter={})
        self.assertGreater(admin['count'], 0, "Admin user should count this object")

    def _test_patch(self, model_obj, attr, new_attr_value=None):
        """ Generic test worker to PATCH object"""
        # Create new value
        if new_attr_value is None:
            stamp = datetime.datetime.now().isoformat()
            new_attr_value = getattr(model_obj, attr) + f' - {stamp}'

        # PATCH value
        setattr(model_obj, attr, new_attr_value)
        model_obj.save()

        # Retrieve object again and check if updated
        obj = self.model_class.objects.get(pk=model_obj.id)
        self.assertEqual(getattr(obj, attr), new_attr_value)

    def tearDown(self):
        while len(self.obj_heap) > 0:
            obj = self.obj_heap.pop()
            obj.delete()

        # Testing the internal test framework
        # TODO: This is potentially really confusing since it will cause all tests to fail if database consist of
        # TODO: stale (test) objects. Potential workaround would be to run the following command on an empty database
        # TODO: to find out which test is creating test entries and not removing them:
        # TODO:     for T in test_*.py; do pytest $T && ./htcli.py run delete-test-data --commit || exit 1; done
        #
        # test_objs = find_stale_test_objects()
        # self.assertEqual(len(test_objs), 0, msg=f"Created objects are not marked for removal! {test_objs}")

    def delete_after_test(self, obj):
        self.obj_heap.append(obj)
