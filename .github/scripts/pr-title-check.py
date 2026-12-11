#!/usr/bin/env python3

import os
import string
import sys
from collections import namedtuple

Result = namedtuple("Result", ("ok", "code", "message"))

VERBS = {
    "add", "adjust", "align", "allow", "apply", "avoid", "bring", "bump",
    "build", "cache", "change", "check", "clean", "combine", "configure",
    "copy", "correct", "create", "delete", "deprecate", "detect", "disable",
    "do", "document", "download", "drop", "enable", "enhance", "ensure", "export",
    "expose", "extend", "extract", "fix", "format", "get", "group", "guard",
    "handle", "harden", "hide", "ignore", "implement", "import", "improve",
    "include", "increase", "initialize", "install", "introduce", "keep",
    "load", "log", "make", "merge", "migrate", "move", "normalize",
    "optimize", "parse", "pin", "prepare", "prevent", "print", "raise",
    "read", "reduce", "refactor", "reformat", "regenerate", "remove",
    "rename", "reorder", "render", "replace", "report", "restore",
    "restrict", "return", "revert", "reword", "re-run", "run", "sanitize",
    "set", "share", "show", "simplify", "skip", "sort", "split", "start",
    "stop", "support", "switch", "sync", "test", "tighten", "track", "treat",
    "unify", "update", "upgrade", "upload", "use", "validate", "verify",
    "wrap", "write",
}

IRREGULAR_PAST = {
    "brought": "bring",
    "built": "build",
    "did": "do",
    "got": "get",
    "hid": "hide",
    "kept": "keep",
    "made": "make",
    "ran": "run",
    "re-ran": "re-run",
    "wrote": "write",
}

PUNCT = string.punctuation

UNKNOWN_HINT = (
    "PR title should be phrased as an imperative sentence describing what "
    "was added, fixed, or changed (see CONTRIBUTING.md); '{first}' is not a "
    "recognized verb form — if it is one, add it to VERBS in "
    ".github/scripts/pr-title-check.py."
)


def _past_tense_stems(word):
    if word.endswith("ied") and len(word) > 4:
        return [word[:-3] + "y"]
    if word.endswith("ed") and len(word) > 3:
        stem = word[:-2]
        stems = [stem, stem + "e"]
        if len(stem) >= 2 and stem[-1] == stem[-2]:
            stems.append(stem[:-1])
        return stems
    return []


def _gerund_stems(word):
    if word.endswith("ing") and len(word) > 4:
        stem = word[:-3]
        stems = [stem, stem + "e"]
        if len(stem) >= 2 and stem[-1] == stem[-2]:
            stems.append(stem[:-1])
        return stems
    return []


def _third_person_stems(word):
    if word.endswith("ies") and len(word) > 4:
        return [word[:-3] + "y"]
    if word.endswith("es") and len(word) > 3:
        return [word[:-2], word[:-1]]
    if word.endswith("s") and len(word) > 2:
        return [word[:-1]]
    return []


def _suggest(title, first_raw, base):
    rest = title[len(first_raw):].strip()
    return (base.capitalize() + " " + rest).strip()


def check_title(title, strict_tense=False):
    title = (title or "").strip()
    if not title:
        return Result(False, "empty", "PR title must not be empty.")
    first_raw = title.split()[0]
    word = first_raw.lower().strip(PUNCT)
    if word and word[0].isdigit():
        return Result(
            False,
            "leading_number",
            f"PR title must not start with an issue number ('{first_raw}'); "
            "reference the issue in the PR description using a closing "
            "keyword (e.g., 'closes #123') instead.",
        )
    if not word or not word[0].isalpha():
        return Result(False, "unknown", UNKNOWN_HINT.format(first=first_raw))
    if word in VERBS:
        return Result(True, None, None)
    base = IRREGULAR_PAST.get(word)
    if base is None and word.endswith("ed"):
        base = next((s for s in _past_tense_stems(word) if s in VERBS), None)
    if base:
        if strict_tense:
            suggestion = _suggest(title, first_raw, base)
            return Result(
                False,
                "past_tense",
                f"PR title starts with a past-tense verb ('{first_raw}'); "
                f"use the imperative form instead: '{suggestion}'.",
            )
        return Result(True, None, None)
    if word.endswith("ing"):
        base = next((s for s in _gerund_stems(word) if s in VERBS), None)
        if base:
            suggestion = _suggest(title, first_raw, base)
            return Result(
                False,
                "gerund",
                f"PR title starts with a gerund ('{first_raw}'); use the "
                f"imperative form instead: '{suggestion}'.",
            )
    if word.endswith("s"):
        base = next((s for s in _third_person_stems(word) if s in VERBS), None)
        if base:
            suggestion = _suggest(title, first_raw, base)
            return Result(
                False,
                "third_person",
                f"PR title starts with a third-person verb ('{first_raw}'); "
                f"use the imperative form instead: '{suggestion}'.",
            )
    return Result(False, "unknown", UNKNOWN_HINT.format(first=first_raw))


def main():
    title = os.environ.get("PR_TITLE", "")
    strict = os.environ.get("STRICT_TENSE", "").strip().lower() in ("1", "true", "yes", "on")
    result = check_title(title, strict_tense=strict)
    if result.ok:
        print(f"PR title check passed: {title}")
        return 0
    print(f"::error::{result.message}")
    print(f"error: {result.message}", file=sys.stderr)
    return 1


if __name__ == "__main__":
    sys.exit(main())
