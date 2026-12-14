from hashtopolis import CrackerType, HashtopolisError
from utils import BaseTest


class CrackerTypeTest(BaseTest):
    model_class = CrackerType

    def create_test_object(self, *nargs, **kwargs):
        return self.create_crackertype(*nargs, **kwargs)

    def test_create(self):
        model_obj = self.create_test_object()
        self._test_create(model_obj)

    def test_patch(self):
        model_obj = self.create_test_object()
        self._test_patch(model_obj, 'typeName', 'generic - edited')

    def test_delete(self):
        model_obj = self.create_test_object(delete=False)
        self._test_delete(model_obj)

    def test_exception(self):
        self._test_exception(self.create_test_object, file_id='002', delete=False)

    def test_expandables(self):
        model_obj = self.create_test_object()
        expandables = ['crackerVersions']
        self._test_expandables(model_obj, expandables)

    def test_create_upper_case_name_rejects(self):
        # type names are lower case only, e.g. hashcat binaries are recognized
        # by the exact type name 'hashcat'
        for type_name in ['Hashcat', 'HASHCAT', 'hashCat', 'Generic']:
            with self.subTest(type_name=type_name):
                with self.assertRaises(HashtopolisError) as e:
                    self.create_test_object(extra_payload={'typeName': type_name}, delete=False)
                self.assertEqual(400, e.exception.status_code)

    def test_patch_upper_case_name_rejects(self):
        model_obj = self.create_test_object()
        model_obj.typeName = 'Generic'
        with self.assertRaises(HashtopolisError) as e:
            model_obj.save()
        self.assertEqual(400, e.exception.status_code)

        model_obj = CrackerType.objects.get(pk=model_obj.id)
        self.assertEqual('generic2', model_obj.typeName)
