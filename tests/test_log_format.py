import json
import re
import unittest

from jsonschema import Draft202012Validator

from log_format import INVALID, PAGE, SCHEMA, VALID, broken_fields, rows, section
from reference_schema import ROOT, plain

FIELDS = [
    "time",
    "level",
    "message",
    "service",
    "environment",
    "version",
    "request_id",
    "trace_id",
    "method",
    "route",
    "status",
    "milliseconds",
    "origin",
    "error",
    "fields",
]
ERROR = {"type": "OrderAlreadyPaid", "code": None, "places": ["src/orders/pay.ts:48:5"], "cause": None}


class LineCase(unittest.TestCase):
    def assert_accepts(self, field, values, example="request_served"):
        for value in values:
            with self.subTest(field=field, value=value):
                self.assertEqual(broken_fields({**VALID[example], field: value}), set())

    def assert_refuses(self, field, values, example="request_served"):
        for value in values:
            with self.subTest(field=field, value=value):
                self.assertIn(field, broken_fields({**VALID[example], field: value}))


class ExamplesTest(unittest.TestCase):
    def test_the_schema_is_itself_valid(self):
        Draft202012Validator.check_schema(SCHEMA)

    def test_accepts_every_valid_example(self):
        for name, line in VALID.items():
            with self.subTest(example=name):
                self.assertEqual(broken_fields(line), set())

    def test_refuses_every_invalid_example_for_the_field_it_breaks(self):
        for name, example in INVALID.items():
            with self.subTest(example=name):
                self.assertEqual(broken_fields(example["line"]), {example["breaks"]})

    def test_keeps_the_examples_without_a_request_id_or_with_a_malformed_one(self):
        self.assertNotIn("request_id", INVALID["without_request_id"]["line"])
        self.assertEqual(INVALID["without_request_id"]["breaks"], "request_id")
        self.assertEqual(INVALID["request_id_not_checked"]["breaks"], "request_id")

    def test_ci_runs_these_checks_on_every_pull_request(self):
        workflow = (ROOT / ".github" / "workflows" / "tests.yml").read_text(encoding="utf-8")

        self.assertIn("pull_request:", workflow)
        self.assertIn("-m unittest discover --start-directory tests", workflow)

    def test_refuses_what_is_not_an_object(self):
        for line in ("ERROR the order is lost", ["time"], None):
            with self.subTest(line=line):
                self.assertFalse(Draft202012Validator(SCHEMA).is_valid(line))


class FieldsTest(LineCase):
    def test_requires_every_field(self):
        self.assertEqual(SCHEMA["required"], FIELDS)

        for field in FIELDS:
            line = {name: value for name, value in VALID["request_served"].items() if name != field}
            with self.subTest(field=field):
                self.assertIn(field, broken_fields(line))

    def test_refuses_a_field_out_of_the_list(self):
        self.assert_refuses("email", ["ada@example.com"])
        self.assert_refuses("url", ["/orders/42"])

    def test_takes_a_utc_time_with_milliseconds(self):
        self.assert_refuses(
            "time",
            ["2026-12-25 09:30:00", "2026-12-25T09:30:00Z", "2026-12-25T09:30:00.120+01:00", "2026-13-25T09:30:00.120Z"],
        )

    def test_takes_four_levels(self):
        self.assert_accepts("level", ["debug", "info", "warning"])
        self.assert_refuses("level", ["INFO", "warn", "fatal", None])

    def test_takes_a_status_and_a_duration_that_exist(self):
        self.assert_accepts("milliseconds", [0, 12, 0.4])
        self.assert_refuses("milliseconds", [-1, "12"])
        self.assert_refuses("status", [99, 600, "200"])

    def test_holds_one_line_per_field(self):
        for field in ("message", "service", "environment", "version", "request_id", "route"):
            self.assert_refuses(field, [f"{VALID['request_served'][field]}\n"])


class RequestTest(LineCase):
    def test_takes_a_uuid_or_32_hexadecimal_characters(self):
        self.assert_accepts(
            "request_id",
            ["0b8f6a52-6c1e-4f0e-9d53-3f1c2a7be904", "0B8F6A52-6C1E-4F0E-9D53-3F1C2A7BE904", "0b8f6a526c1e4f0e9d533f1c2a7be904"],
        )

    def test_refuses_any_other_request_id(self):
        self.assert_refuses("request_id", ["", "42", "ada@example.com", "0612345678", "g" * 32, "a" * 33, "a" * 64])

    def test_refuses_a_request_without_its_id(self):
        self.assertLessEqual({"method", "route"}, broken_fields({**VALID["request_served"], "request_id": None}))

    def test_refuses_a_request_without_method_or_route(self):
        self.assert_refuses("method", [None])
        self.assert_refuses("route", [None])

    def test_gives_the_status_and_the_duration_together(self):
        self.assert_refuses("milliseconds", [None])
        self.assert_refuses("milliseconds", [12], example="during_a_request")

    def test_takes_the_trace_id_of_w3c(self):
        self.assert_accepts("trace_id", [None, "4bf92f3577b34da6a3ce929d0e0e4736"])
        self.assert_refuses("trace_id", ["0" * 32, "4BF92F3577B34DA6A3CE929D0E0E4736", "4bf92f35"])

    def test_refuses_a_method_that_the_client_invents(self):
        self.assert_accepts("method", ["GET", "OTHER"])
        self.assert_refuses("method", ["get", "ada@example.com"])


class RouteTest(LineCase):
    def test_takes_the_template_of_a_route(self):
        self.assert_accepts("route", ["/", "/health", "/v1/orders/{id}", "/auth/2fa", "/openapi.json", "unmatched"])

    def test_refuses_a_real_address(self):
        self.assert_refuses(
            "route",
            [
                "/orders/42",
                "/orders/0b8f6a52-6c1e-4f0e-9d53-3f1c2a7be904",
                "/users/ada@example.com",
                "/orders?page=2",
                "https://api.example.com/orders",
                "/orders/{id:int}",
                "unknown",
            ],
        )


class PersonalDataTest(LineCase):
    def test_leaves_no_field_for_personal_data_or_the_content_of_a_request(self):
        for field in ("ip", "email", "phone", "name", "password", "token", "cookie", "headers", "body", "query"):
            self.assert_refuses(field, ["redacted"])

    def test_refuses_personal_data_in_place_of_a_route(self):
        self.assert_refuses("route", ["/users/0612345678", "/clients/203.0.113.7", "/reset?token=abc123"])

    def test_refuses_a_secret_with_its_value_in_a_message(self):
        self.assert_refuses(
            "message",
            [
                "refused token=abc123",
                "read client_secret=abc123",
                "sent cookie=abc123",
                "cannot reach postgres://app:hunter2@db/shop",
            ],
        )

    def test_refuses_what_a_message_must_never_hold(self):
        self.assert_refuses(
            "message",
            [
                "no user for ada@example.com",
                "refused 203.0.113.7",
                "refused 2001:db8::1",
                "called +33 6 12 34 56 78",
                "called 0612345678",
                "GET https://api.example.com/orders",
                "sent Bearer abcdefghijklmnop0123",
                "read eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiI0MiJ9",
                "login with password=hunter2",
            ],
        )

    def test_accepts_a_message_that_names_an_error_and_its_place(self):
        self.assert_accepts(
            "message",
            [
                "OrderAlreadyPaid at src/Orders/OrderService.php:48",
                "OrderService::pay failed at orders.rs:12:5",
                "job orders.send_receipt 0b8f6a52-6c1e-4f0e-9d53-3f1c2a7be904 failed",
                "invalid token: the session is over",
            ],
        )


class OriginTest(LineCase):
    def test_takes_an_origin_for_an_error_only(self):
        self.assert_accepts("origin", ["orbel", "product", "unknown"], example="error_of_orbel")
        self.assert_refuses("origin", [None, "database"], example="error_of_orbel")
        self.assert_refuses("origin", ["orbel"])

    def test_the_page_gives_an_example_of_each_origin(self):
        cases = {plain(row["Origin"]): plain(row["Example"]) for row in rows("## Where an error comes from")}

        self.assertEqual(set(cases), {"orbel", "product", "unknown"})
        for origin, example in cases.items():
            with self.subTest(origin=origin):
                self.assertEqual(VALID[example]["origin"], origin)


class ErrorTest(LineCase):
    def test_takes_the_type_the_places_and_the_causes_of_an_error(self):
        self.assert_accepts(
            "error",
            [
                None,
                ERROR,
                {**ERROR, "type": "App\\Orders\\OrderAlreadyPaid", "code": "23505"},
                {**ERROR, "type": "*errors.errorString", "places": []},
                {**ERROR, "cause": {**ERROR, "type": "shop::orders::Refused", "code": "ECONNREFUSED"}},
            ],
            example="error_of_orbel",
        )

    def test_takes_an_error_at_any_level(self):
        self.assert_accepts("error", [ERROR], example="during_a_request")

    def test_leaves_no_member_for_the_text_of_an_error(self):
        told = {**ERROR, "message": "Duplicate entry 'ada@example.com'"}

        self.assert_refuses("error", [told, {**ERROR, "cause": told}, {**ERROR, "stack": "Error: refused"}])

    def test_refuses_a_member_that_holds_a_text(self):
        self.assert_refuses(
            "error",
            [
                {**ERROR, "type": "no user for ada@example.com"},
                {**ERROR, "code": "Key (id)=(42)"},
                {**ERROR, "places": ["https://api.example.com/orders:80"]},
                {**ERROR, "places": ["no user Ada:48"]},
            ],
        )

    def test_requires_every_member(self):
        for member in ERROR:
            self.assert_refuses("error", [{name: value for name, value in ERROR.items() if name != member}])


class FieldsOfTheProjectTest(LineCase):
    def test_takes_simple_values_under_names_in_snake_case(self):
        self.assert_accepts("fields", [None, {"order_id": 42, "paid": True, "state": "waiting", "coupon": None}])
        self.assert_refuses("fields", [{}, {"orderId": 42}, {"order-id": 42}, {"order": {"id": 42}}, {"orders": [42]}])

    def test_refuses_a_name_that_announces_what_is_never_written(self):
        for name in ("email", "customer_phone", "api_key", "session_token", "client_ip", "full_name", "body"):
            self.assert_refuses("fields", [{name: "redacted"}])

    def test_refuses_what_a_value_must_never_hold(self):
        for value in ("ada@example.com", "0612345678", "203.0.113.7", "Bearer abcdefghijklmnop0123", "two\nlines"):
            self.assert_refuses("fields", [{"customer": value}])

    def test_holds_twenty_fields_at_most(self):
        self.assert_accepts("fields", [{f"field_{number}": number for number in range(20)}])
        self.assert_refuses("fields", [{f"field_{number}": number for number in range(21)}])


class PageTest(unittest.TestCase):
    def test_describes_every_field(self):
        self.assertEqual([plain(row["Field"]) for row in rows("## The fields")], FIELDS)

    def test_names_what_is_never_written(self):
        never = section("## What is never written")

        for forbidden in (
            "token",
            "password",
            "cookie",
            "content of a request",
            "phone number",
            "name of a person",
            "email address",
            "IP address",
            "real address",
        ):
            with self.subTest(forbidden=forbidden):
                self.assertIn(forbidden, never)

    def test_shows_a_line_that_the_schema_accepts(self):
        shown = re.search(r"```json\n(.+)\n```", PAGE.read_text(encoding="utf-8"))[1]

        self.assertEqual(json.loads(shown), VALID["request_served"])


if __name__ == "__main__":
    unittest.main()
