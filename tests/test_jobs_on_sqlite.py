import re
import sqlite3
import time
import unittest

from reference_schema import plain, rows, section, tables

HIGH, NORMAL = 1, 2
NULLABLE = ("unique_key", "expires_at", "available_at", "lease_id", "last_error")
JOB = {
    "id": "job",
    "name": "orders.send_receipt",
    "payload": "{}",
    "state": "queued",
    "priority": NORMAL,
    "attempts": 0,
    "max_attempts": 10,
    "retry_wait_ms": 30_000,
    "lease_ms": 300_000,
}
TAKE = """
    UPDATE orbel_jobs
    SET state = 'running', attempts = attempts + 1, lease_id = ?, available_at = {now} + lease_ms
    WHERE id = ? AND attempts = ? AND available_at <= {now}
"""


def column_definition(row):
    name = plain(row["Column"])
    key = " PRIMARY KEY" if name == "id" else ""
    required = "" if name in NULLABLE else " NOT NULL"
    return f"{name} {plain(row['SQLite'])}{key}{required}"


def documented_indexes():
    return re.findall(r"^- `(\([^`]+\))`", section("### The tables"), re.MULTILINE)


def documented_sql(rule, pattern):
    row = next(row for row in rows("### On each database") if plain(row[""]) == rule)
    return re.search(pattern, row["SQLite"])[1]


class JobsOnSqliteTest(unittest.TestCase):
    def setUp(self):
        self.database = sqlite3.connect(":memory:")
        self.addCleanup(self.database.close)
        self.now = documented_sql("Now, in milliseconds", r"^`([^`]+)`$")
        self.on_same_key = documented_sql("Two enqueue with one key", r"`INSERT \.\.\. ([^`]+)`")
        self.next_job = documented_sql("Next job", r"`(WHERE [^`]+)`")
        self.create_table()

    def create_table(self):
        jobs, _, _ = tables("### The tables")
        columns = ", ".join(column_definition(row) for row in jobs)
        next_index, key_index = documented_indexes()

        self.database.execute(f"CREATE TABLE orbel_jobs ({columns})")
        self.database.execute(f"CREATE INDEX orbel_jobs_next ON orbel_jobs {next_index}")
        self.database.execute(f"CREATE UNIQUE INDEX orbel_jobs_key ON orbel_jobs {key_index}")

    def record(self, available_at, **values):
        job = {**JOB, **values}
        columns = ", ".join(job)
        parameters = ", ".join(f":{column}" for column in job)
        self.database.execute(
            f"INSERT INTO orbel_jobs ({columns}, available_at, created_at) "
            f"VALUES ({parameters}, {available_at}, {self.now}) {self.on_same_key}",
            job,
        )

    def take(self, lease_id, attempts):
        statement = TAKE.format(now=self.now)
        return self.database.execute(statement, (lease_id, "job", attempts)).rowcount

    def recorded_ids(self):
        return [job_id for (job_id,) in self.database.execute("SELECT id FROM orbel_jobs ORDER BY id")]

    def next_id(self, priority):
        return self.database.execute(f"SELECT id FROM orbel_jobs {self.next_job}", (priority,)).fetchone()

    def test_now_is_in_milliseconds(self):
        (now,) = self.database.execute(f"SELECT {self.now}").fetchone()

        self.assertAlmostEqual(now, time.time() * 1000, delta=1000)

    def test_only_one_of_two_workers_takes_a_job(self):
        self.record(self.now)

        self.assertEqual([self.take("first", 0), self.take("second", 0)], [1, 0])

    def test_a_job_whose_lease_ended_is_taken_again(self):
        self.record(f"{self.now} - 1", state="running")

        self.assertEqual(self.take("second", 0), 1)

    def test_a_job_is_not_taken_before_its_time(self):
        self.record(f"{self.now} + 60000")

        self.assertEqual(self.take("first", 0), 0)

    def test_a_failed_job_is_never_taken(self):
        self.record("NULL", state="failed")

        self.assertEqual(self.take("first", 0), 0)

    def test_two_jobs_with_one_key_keep_the_first(self):
        self.record(self.now, id="first", unique_key="order:42")
        self.record(self.now, id="second", unique_key="order:42")

        self.assertEqual(self.recorded_ids(), ["first"])

    def test_a_key_belongs_to_the_name_of_a_job(self):
        self.record(self.now, id="first", unique_key="order:42")
        self.record(self.now, id="second", unique_key="order:42", name="orders.cancel_unpaid")

        self.assertEqual(self.recorded_ids(), ["first", "second"])

    def test_jobs_without_a_key_are_all_kept(self):
        self.record(self.now, id="first")
        self.record(self.now, id="second")

        self.assertEqual(self.recorded_ids(), ["first", "second"])

    def test_the_next_job_is_the_earliest_of_its_priority(self):
        self.record("NULL", id="failed", state="failed")
        self.record("2000", id="later")
        self.record("1000", id="earlier")
        self.record("3000", id="urgent", priority=HIGH)

        self.assertEqual([self.next_id(HIGH), self.next_id(NORMAL)], [("urgent",), ("earlier",)])

    def test_the_next_job_is_read_through_the_index(self):
        query = f"EXPLAIN QUERY PLAN SELECT * FROM orbel_jobs {self.next_job}"

        plan = [step[-1] for step in self.database.execute(query, (NORMAL,))]

        self.assertEqual(len(plan), 1, plan)
        self.assertIn("orbel_jobs_next", plan[0])


if __name__ == "__main__":
    unittest.main()
