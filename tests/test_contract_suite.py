import os
import re
import subprocess
import sys
import unittest
from contextlib import contextmanager
from threading import Thread

import fake_faults
from fake_application import FakeApplication
from fake_server import server_of
from reference_schema import ROOT

ANY_FREE_PORT = 0
FAULTS = {
    fake_faults.object_out_of_data: "test_answers_an_object_in_data",
    fake_faults.page_without_meta: "test_answers_a_page_with_its_meta",
    fake_faults.created_without_location: "test_says_where_a_created_object_is",
    fake_faults.refusal_without_allow: "test_refuses_a_method_without_a_route",
    fake_faults.input_refused_at_its_limits: "test_accepts_an_input_at_its_limits",
    fake_faults.problem_as_plain_json: "test_refuses_an_unknown_address",
    fake_faults.problem_of_another_request: "test_refuses_an_unknown_id",
    fake_faults.first_wrong_field_only: "test_names_every_wrong_field_at_once",
    fake_faults.first_wrong_field_left_out: "test_names_every_wrong_field_at_once",
    fake_faults.older_openapi: "test_is_an_openapi_3_1_document",
    fake_faults.address_left_out: "test_describes_every_address",
    fake_faults.protection_left_out: "test_says_which_addresses_ask_for_a_session",
    fake_faults.description_open_to_any_method: "test_refuses_to_change_the_description",
    fake_faults.any_password_accepted: "test_refuses_a_wrong_password",
    fake_faults.session_not_asked_for: "test_refuses_a_request_without_a_session",
    fake_faults.renewed_session_kept: "test_renews_a_session",
    fake_faults.closed_session_kept: "test_closes_a_session",
    fake_faults.limit_reached_at_once: "test_answers_the_requests_within_the_limit",
    fake_faults.limit_never_reached: "test_refuses_the_request_over_the_limit",
    fake_faults.health_down: "test_says_that_it_is_up_and_ready",
    fake_faults.page_out_of_bounds_accepted: "test_refuses_a_page_out_of_bounds",
    fake_faults.unreadable_body_taken_for_wrong_fields: "test_refuses_a_body_that_it_cannot_read",
    fake_faults.body_type_not_checked: "test_refuses_a_body_that_is_not_json",
    fake_faults.session_of_another_user: "test_opens_a_session",
}
# Each theme with one case where the request succeeds, and one where it is refused.
THEMES = {
    "responses": ("test_answers_an_object_in_data", "test_refuses_a_method_without_a_route"),
    "errors": ("test_accepts_an_input_at_its_limits", "test_names_every_wrong_field_at_once"),
    "openapi": ("test_is_an_openapi_3_1_document", "test_refuses_to_change_the_description"),
    "sessions": ("test_opens_a_session", "test_refuses_a_wrong_password"),
    "limits": ("test_answers_the_requests_within_the_limit", "test_refuses_the_request_over_the_limit"),
}
TEST_NAME = re.compile(r"^    def (test_\w+)\(", re.MULTILINE)


def tests_of(theme):
    return set(TEST_NAME.findall((ROOT / "contract" / f"test_{theme}.py").read_text(encoding="utf-8")))


@contextmanager
def running(answer):
    server = server_of(answer, ANY_FREE_PORT)
    thread = Thread(target=server.serve_forever)
    thread.start()
    try:
        yield f"http://127.0.0.1:{server.server_port}"
    finally:
        server.shutdown()
        server.server_close()
        thread.join()


def run_suite(answer):
    with running(answer) as url:
        return subprocess.run(
            [sys.executable, "-m", "unittest", "discover", "--start-directory", str(ROOT / "contract")],
            # A cache of bytecode in contract/ would be a new file of the repository.
            env={**os.environ, "CONTRACT_URL": url, "PYTHONDONTWRITEBYTECODE": "1"},
            capture_output=True,
            text=True,
        )


class ContractSuiteTest(unittest.TestCase):
    def test_covers_each_theme_with_a_success_and_a_refusal(self):
        for theme, cases in THEMES.items():
            with self.subTest(theme=theme):
                self.assertEqual(set(cases) - tests_of(theme), set())

    def test_proves_that_each_of_its_tests_can_fail(self):
        written = set().union(*(tests_of(theme) for theme in THEMES))

        self.assertEqual(set(FAULTS.values()), written)

    def test_passes_a_conforming_server(self):
        run = run_suite(FakeApplication().answer)

        self.assertEqual(run.returncode, 0, run.stderr)

    def test_fails_a_faulty_server(self):
        for fault, failing_test in FAULTS.items():
            with self.subTest(fault=fault.__name__):
                application = FakeApplication()
                run = run_suite(lambda request: fault(request, application.answer))

                self.assertEqual(run.returncode, 1, run.stderr)
                self.assertIn(f"FAIL: {failing_test} ", run.stderr)


if __name__ == "__main__":
    unittest.main()
