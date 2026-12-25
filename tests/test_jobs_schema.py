import re
import unittest
from itertools import chain, product

from reference_schema import DATABASES, plain, rows, section, tables

JOB_COLUMNS = [
    "id",
    "name",
    "payload",
    "unique_key",
    "state",
    "priority",
    "attempts",
    "max_attempts",
    "retry_wait_ms",
    "lease_ms",
    "expires_at",
    "available_at",
    "lease_id",
    "last_error",
    "created_at",
]
SCHEDULE_COLUMNS = ["name", "cron", "time_zone", "next_at"]
WORKER_COLUMNS = ["id", "started_at", "seen_at", "expected_by"]
COLUMN_TYPE = r"^[A-Z]+(\(\d+\))?( CHARACTER SET ascii COLLATE ascii_bin)?$"


def defaults(table):
    return {plain(row["Option"]): plain(row["Default"]) for row in table}


def enqueue_defaults():
    _, options = tables("### Names")
    return defaults(options)


class TablesTest(unittest.TestCase):
    def test_lists_every_column_of_the_tables(self):
        columns = [[plain(row["Column"]) for row in table] for table in tables("### The tables")]

        self.assertEqual(columns, [JOB_COLUMNS, SCHEDULE_COLUMNS, WORKER_COLUMNS])

    def test_types_every_column_on_each_database(self):
        columns = chain.from_iterable(tables("### The tables"))

        for row, database in product(columns, DATABASES):
            with self.subTest(column=row["Column"], database=database):
                self.assertRegex(plain(row[database]), COLUMN_TYPE)


class StatesTest(unittest.TestCase):
    def test_stores_three_states(self):
        jobs, _, _ = tables("### The tables")
        state = next(row for row in jobs if plain(row["Column"]) == "state")

        self.assertEqual(state["Holds"], "`queued`, `running` or `failed`")

    def test_describes_every_transition(self):
        transitions = [(plain(row["From"]), plain(row["To"])) for row in rows("### The states")]

        self.assertEqual(
            transitions,
            [
                ("none", "queued"),
                ("queued", "queued"),
                ("queued", "deleted"),
                ("queued, or running whose lease ended", "running"),
                ("running", "deleted"),
                ("running", "queued"),
                ("running", "failed"),
                ("queued or running", "failed"),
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
        self.assertEqual(self.default_of("JOB_POLL_INTERVAL"), 250)

    def test_default_waits_add_up_to_about_three_hours(self):
        retries = section("### Retries")
        base = int(re.fullmatch(r"(\d+) seconds", enqueue_defaults()["retry_wait"])[1])
        failures = range(1, self.default_of("JOB_MAX_ATTEMPTS"))

        outage = sum(min(base * 2 ** (failure - 1), 3600) for failure in failures)

        self.assertIn("`retry_wait × 2^(n-1)`, one hour at most", retries)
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

    def test_promises_a_start_in_less_than_500_ms(self):
        self.assertIn("Without load, less than 500 ms later", section("### What is guaranteed"))

    def test_asks_a_handler_to_bear_a_second_run(self):
        self.assertIn(
            "A handler must therefore give the same result when it runs twice",
            section("### What is guaranteed"),
        )


class SharedNamesTest(unittest.TestCase):
    def test_names_the_tables_and_the_calls(self):
        names = section("### Names")

        for name in (
            "orbel_jobs",
            "orbel_job_schedules",
            "orbel_job_workers",
            "enqueue(name, payload)",
            "enqueue(name, payload, options)",
            "enqueueAt(name, payload, time)",
            "cancel(name, key)",
            "reschedule(name, key, time)",
            "job.complete(work)",
            "schedule(name, cron, options)",
            "app.jobs(...)",
        ):
            with self.subTest(name=name):
                self.assertIn(f"`{name}`", names)

    def test_lists_the_options_of_a_job(self):
        self.assertEqual(
            list(enqueue_defaults()),
            ["at", "key", "priority", "max_attempts", "retry_wait", "lease", "expires_at"],
        )

    def test_lists_the_job_commands(self):
        commands = section("## Commands")

        for command in ("jobs delete", "jobs retry", "jobs status", "jobs work"):
            with self.subTest(command=command):
                self.assertIn(f"`{command}`", commands)

    def test_the_status_tells_the_late_jobs_and_the_workers(self):
        status = next(row for row in rows("## Commands") if plain(row["Command"]) == "jobs status")

        self.assertIn('"oldest_late_ms"', status["Answer"])
        self.assertIn('"workers": [{id, started_at, seen_at, late}]', status["Answer"])


class UniqueKeyTest(unittest.TestCase):
    def test_lists_every_answer_of_cancel_and_reschedule(self):
        answers = [plain(row["Answer"]) for row in rows("### A unique key")]

        self.assertEqual(
            answers,
            ["cancelled, rescheduled", "running", "failed", "not_found", "expires_first"],
        )


class RegularJobsTest(unittest.TestCase):
    def test_a_missed_run_takes_place_once_in_utc_by_default(self):
        options, _ = tables("### Regular jobs")

        self.assertEqual(defaults(options)["time_zone"], "UTC")
        self.assertEqual(defaults(options)["missed"], "once")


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
