import re
import unittest

from fake_application import FakeApplication
from reference_schema import ROOT

# fake_application puts contract/ on the path, so this import comes after it.
from application import (
    EMAIL,
    HIGHEST_PRIORITY,
    LONGEST_TITLE,
    NOTES,
    PASSWORD,
    PROTECTED,
    PUBLIC,
    REQUESTS_ALLOWED,
    WINDOW_SECONDS,
)

ADDRESS = re.compile(r"^\| `([A-Z]+) (/v1/[^`]*)` \| (yes|no) \|", re.MULTILINE)
SETTINGS = (
    "APP_NAME",
    "APP_VERSION",
    "APP_ENV",
    "APP_DEBUG",
    "HOST",
    "PORT",
    "DATABASE_URL",
    "SESSION_LIFETIME",
    "SESSION_COOKIE",
    "TRUSTED_PROXIES",
    "APP_HOSTS",
)
LANGUAGE = re.compile(r"\b(PHP|Python|Node\.js|TypeScript|Go|Rust|Kotlin|Java|Swift)\b")


class ContractApplicationTest(unittest.TestCase):
    def setUp(self):
        self.page = (ROOT / "contract" / "APPLICATION.md").read_text(encoding="utf-8")

    def documented(self, session):
        return {(method, path) for method, path, asked in ADDRESS.findall(self.page) if asked == session}

    def test_the_page_lists_the_addresses_that_the_suite_expects(self):
        self.assertEqual(self.documented("no"), PUBLIC)
        self.assertEqual(self.documented("yes"), PROTECTED)

    def test_the_page_lists_the_rows_that_the_suite_expects(self):
        self.assertIn(f"| 1 | `{EMAIL}` | `{PASSWORD}` |", self.page)
        for note in NOTES:
            with self.subTest(note=note["id"]):
                row = f"| {note['id']} | `{note['title']}` | `{note['email']}` | {note['priority']} |"
                self.assertIn(row, self.page)

    def test_the_page_gives_the_limit_that_the_suite_expects(self):
        self.assertIn(f"{REQUESTS_ALLOWED} requests in {WINDOW_SECONDS} seconds", self.page)

    def test_the_page_gives_each_setting(self):
        settings = self.page.split("## Settings")[1].split("\n## ")[0]
        for name in SETTINGS:
            with self.subTest(setting=name):
                self.assertRegex(settings, rf"(?m)^\|[^|]*`{name}`[^|]*\|[^|]+\|")

    def test_the_page_gives_the_rules_that_the_suite_expects(self):
        self.assertIn(f"| `title` | A text of 1 to {LONGEST_TITLE} characters |", self.page)
        self.assertIn(f"| `priority` | An integer from 1 to {HIGHEST_PRIORITY} |", self.page)

    def test_the_page_describes_the_application_without_a_language(self):
        description, differences = self.page.split("## Differences between the languages")

        self.assertNotRegex(description, LANGUAGE)
        self.assertRegex(differences, LANGUAGE)


class FakeApplicationTest(unittest.TestCase):
    def test_serves_each_address_of_the_witness_application(self):
        served = FakeApplication().operations()

        self.assertEqual((PUBLIC | PROTECTED) - served, set())


if __name__ == "__main__":
    unittest.main()
