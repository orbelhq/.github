import re
import unittest
from itertools import product

from reference_schema import DATABASES, plain, rows, section

COLUMNS = [
    "id",
    "name",
    "payload",
    "state",
    "attempts",
    "available_at",
    "lease_id",
    "last_error",
    "created_at",
]


class TableTest(unittest.TestCase):
    def test_lists_every_column_of_the_table(self):
        self.assertEqual([plain(row["Column"]) for row in rows("### The table")], COLUMNS)

    def test_types_every_column_on_each_database(self):
        for row, database in product(rows("### The table"), DATABASES):
            with self.subTest(column=row["Column"], database=database):
                self.assertRegex(plain(row[database]), r"^[A-Z]+(\(\d+\))?$")


class StatesTest(unittest.TestCase):
    def test_stores_three_states(self):
        state = next(row for row in rows("### The table") if plain(row["Column"]) == "state")

        self.assertEqual(state["Holds"], "`queued`, `running` or `failed`")

    def test_describes_every_transition(self):
        transitions = [(plain(row["From"]), plain(row["To"])) for row in rows("### The states")]

        self.assertEqual(
            transitions,
            [
                ("none", "queued"),
                ("queued, or running whose lease ended", "running"),
                ("running", "deleted"),
                ("running", "queued"),
                ("running", "failed"),
                ("failed", "queued"),
            ],
        )


class RetriesTest(unittest.TestCase):
    def default_of(self, setting):
        row = next(row for row in rows("## Settings") if plain(row["Setting"]) == setting)
        return int(plain(row["Default"]))

    def test_gives_the_defaults_of_the_job_settings(self):
        self.assertEqual(self.default_of("JOB_LEASE"), 300)
        self.assertEqual(self.default_of("JOB_MAX_ATTEMPTS"), 10)
        self.assertEqual(self.default_of("JOB_POLL_INTERVAL"), 1)

    def test_default_waits_add_up_to_about_three_hours(self):
        retries = section("### Retries")
        base = int(re.search(r"`(\d+) × 2\^\(n-1\)` seconds, one hour at most", retries)[1])
        failures = range(1, self.default_of("JOB_MAX_ATTEMPTS"))

        outage = sum(min(base * 2 ** (failure - 1), 3600) for failure in failures)

        self.assertAlmostEqual(outage / 3600, 3, delta=0.25)
        self.assertIn("about three hours", retries)

    def test_counts_an_attempt_when_the_job_is_taken(self):
        self.assertIn("An attempt counts when the worker takes the job", section("### Retries"))


class GuaranteesTest(unittest.TestCase):
    def test_names_each_guarantee(self):
        guarantees = [plain(row["Guarantee"]) for row in rows("### What is guaranteed")]

        self.assertEqual(
            guarantees,
            ["Recorded with its data", "Not lost", "Run at least once, so maybe twice", "Not before its time"],
        )

    def test_asks_a_handler_to_bear_a_second_run(self):
        self.assertIn(
            "A handler must therefore give the same result when it runs twice",
            section("### What is guaranteed"),
        )


class SharedNamesTest(unittest.TestCase):
    def test_names_the_table_and_the_calls(self):
        names = section("### Names")

        for name in ("orbel_jobs", "enqueue(name, payload)", "enqueueAt(name, payload, time)", "app.jobs(...)"):
            with self.subTest(name=name):
                self.assertIn(name, names)

    def test_lists_the_job_commands(self):
        commands = section("## Commands")

        for command in ("jobs delete", "jobs retry", "jobs status", "jobs work"):
            with self.subTest(command=command):
                self.assertIn(f"`{command}`", commands)


class ScopeTest(unittest.TestCase):
    def test_leaves_out_real_time_and_other_services(self):
        scope = section("### Out of the scope")

        self.assertIn("Real time", scope)
        self.assertIn("Any service to install beside the database", scope)

    def test_says_how_each_database_applies_the_rules(self):
        for row, database in product(rows("### On each database"), DATABASES):
            with self.subTest(rule=row[""], database=database):
                self.assertTrue(row[database])


if __name__ == "__main__":
    unittest.main()
