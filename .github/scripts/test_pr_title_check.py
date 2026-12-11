import importlib.util
import os
import subprocess
import sys
import unittest

MODULE_PATH = os.path.join(os.path.dirname(os.path.abspath(__file__)), "pr-title-check.py")
_spec = importlib.util.spec_from_file_location("pr_title_check", MODULE_PATH)
ptc = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(ptc)


def check(title, strict=False):
    return ptc.check_title(title, strict_tense=strict)


class ImperativeTitlesTest(unittest.TestCase):
    def test_imperative_starts_pass(self):
        titles = [
            "Fix cursor handling",
            "Prepare for release",
            "Adjust doc build inputs",
            "Increase timeouts and add pie install with token use to avoid limits",
            "Add line count support for xz and zstd compressed wordlists",
            "Optimize docs upload and keep hash of build",
            "fix memory leak in worker pool",
            "FIX the parsing of cursors",
            "Fix: cursor handling",
            "Re-run the upgrade test",
            "Update",
        ]
        for title in titles:
            with self.subTest(title=title):
                result = check(title)
                self.assertTrue(result.ok)
                self.assertIsNone(result.code)
                self.assertIsNone(result.message)


class PastTenseTitlesTest(unittest.TestCase):
    def test_past_tense_accepted_by_default(self):
        titles = [
            "Added extra test for abstract model factory",
            "Applied the new parsing correctly",
            "Created abstract model factory",
            "Stopped the runaway job",
            "Merged master to resolve conflict",
            "Bumped version to 1.2.1",
        ]
        for title in titles:
            with self.subTest(title=title):
                result = check(title)
                self.assertTrue(result.ok)
                self.assertIsNone(result.code)
                self.assertIsNone(result.message)

    def test_past_tense_rejected_when_strict(self):
        result = check("Merged master to resolve conflict", strict=True)
        self.assertFalse(result.ok)
        self.assertEqual(result.code, "past_tense")
        self.assertIn("Merge master to resolve conflict", result.message)

    def test_imperative_unchanged_when_strict(self):
        result = check("Fix cursor handling", strict=True)
        self.assertTrue(result.ok)
        self.assertIsNone(result.message)


class IrregularPastTenseTitlesTest(unittest.TestCase):
    def test_irregular_past_tense_accepted_by_default(self):
        titles = [
            "Built the documentation",
            "Made the dialog accessible",
            "Wrote regression tests",
            "Ran the upgrade test",
            "Kept the existing behavior",
            "Brought the scripts in line with the new style",
            "Got rid of the memory leak",
            "Hid the debug output",
            "Did the cleanup in two steps",
            "Re-ran the flaky test",
        ]
        for title in titles:
            with self.subTest(title=title):
                result = check(title)
                self.assertTrue(result.ok)
                self.assertIsNone(result.code)
                self.assertIsNone(result.message)

    def test_irregular_past_tense_rejected_when_strict(self):
        cases = {
            "Built the documentation": "Build the documentation",
            "Made the dialog accessible": "Make the dialog accessible",
            "Wrote regression tests": "Write regression tests",
            "Ran the upgrade test": "Run the upgrade test",
        }
        for title, suggestion in cases.items():
            with self.subTest(title=title):
                result = check(title, strict=True)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "past_tense")
                self.assertIn(suggestion, result.message)

    def test_irregular_past_forms_map_to_known_verbs(self):
        for past, base in ptc.IRREGULAR_PAST.items():
            with self.subTest(past=past):
                self.assertIn(base, ptc.VERBS)
                self.assertNotIn(past, ptc.VERBS)
                self.assertEqual(past, past.lower())
                self.assertTrue(all(c.isalpha() or c == "-" for c in past))


class GerundTitlesTest(unittest.TestCase):
    def test_gerund_starts_fail(self):
        cases = {
            "Fixing the cursor handling": "Fix the cursor handling",
            "Running the tests nightly": "Run the tests nightly",
            "Adding support for xz": "Add support for xz",
            "Creating a new factory": "Create a new factory",
            "Updating the version string": "Update the version string",
            "Stopping the service": "Stop the service",
        }
        for title, suggestion in cases.items():
            with self.subTest(title=title):
                result = check(title)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "gerund")
                self.assertIn(suggestion, result.message)

    def test_gerund_starts_fail_when_strict_too(self):
        result = check("Fixing the cursor handling", strict=True)
        self.assertFalse(result.ok)
        self.assertEqual(result.code, "gerund")


class ThirdPersonTitlesTest(unittest.TestCase):
    def test_third_person_starts_fail(self):
        cases = {
            "Fixes the cursor handling": "Fix the cursor handling",
            "Adds support for xz": "Add support for xz",
            "Applies the patch": "Apply the patch",
            "Runs the tests nightly": "Run the tests nightly",
        }
        for title, suggestion in cases.items():
            with self.subTest(title=title):
                result = check(title)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "third_person")
                self.assertIn(suggestion, result.message)


class LeadingNumberTitlesTest(unittest.TestCase):
    def test_issue_number_starts_fail(self):
        titles = [
            "2638: Add support for xz compressed wordlists",
            "#2694 fix cursor handling",
            "123 - fix the thing",
            "2FA support added",
        ]
        for title in titles:
            with self.subTest(title=title):
                result = check(title)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "leading_number")
                self.assertIn("closes #123", result.message)


class UnknownStartsTest(unittest.TestCase):
    def test_unknown_starts_fail(self):
        titles = [
            "Config style fixes, adjusting existing files and add automatic checks",
            "Some new feature",
            "Memory leak in worker pool",
            "During the migration",
            "!!!",
        ]
        for title in titles:
            with self.subTest(title=title):
                result = check(title)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "unknown")
                self.assertIn("CONTRIBUTING.md", result.message)


class EmptyTitlesTest(unittest.TestCase):
    def test_empty_titles_fail(self):
        for title in ("", "   ", None):
            with self.subTest(title=title):
                result = check(title)
                self.assertFalse(result.ok)
                self.assertEqual(result.code, "empty")


class VerbListTest(unittest.TestCase):
    def test_entries_are_clean_lowercase_words(self):
        for verb in ptc.VERBS:
            with self.subTest(verb=verb):
                self.assertEqual(verb, verb.lower())
                self.assertTrue(all(c.isalpha() or c == "-" for c in verb))


class CliTest(unittest.TestCase):
    def run_title(self, title):
        env = dict(os.environ)
        env["PR_TITLE"] = title
        return subprocess.run(
            [sys.executable, MODULE_PATH],
            capture_output=True,
            text=True,
            env=env,
        )

    def test_pass_exits_zero(self):
        proc = self.run_title("Fix cursor handling")
        self.assertEqual(proc.returncode, 0)
        self.assertIn("PR title check passed", proc.stdout)

    def test_failure_exits_one_with_annotation(self):
        proc = self.run_title("2638: Add support for xz wordlists")
        self.assertEqual(proc.returncode, 1)
        self.assertIn("::error::", proc.stdout)
        self.assertIn("error:", proc.stderr)

    def test_strict_tense_env(self):
        env = dict(os.environ)
        env["PR_TITLE"] = "Added extra test for abstract model factory"
        env["STRICT_TENSE"] = "true"
        proc = subprocess.run(
            [sys.executable, MODULE_PATH],
            capture_output=True,
            text=True,
            env=env,
        )
        self.assertEqual(proc.returncode, 1)
        self.assertIn("past-tense", proc.stdout)


if __name__ == "__main__":
    unittest.main()