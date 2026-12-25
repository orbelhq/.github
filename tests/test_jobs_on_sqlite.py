import sqlite3
import unittest

from reference_schema import plain, rows

LEASE = 300
NULLABLE = ("available_at", "lease_id", "last_error")
TAKE = """
    UPDATE orbel_jobs
    SET state = 'running', attempts = attempts + 1, lease_id = ?, available_at = {now} + ?
    WHERE id = ? AND attempts = ? AND available_at <= {now}
"""


def column_definition(row):
    name = plain(row["Column"])
    key = " PRIMARY KEY" if name == "id" else ""
    required = "" if name in NULLABLE else " NOT NULL"
    return f"{name} {plain(row['SQLite'])}{key}{required}"


def documented_now():
    row = next(row for row in rows("### On each database") if row[""] == "Now")
    return plain(row["SQLite"])


class JobsOnSqliteTest(unittest.TestCase):
    def setUp(self):
        self.database = sqlite3.connect(":memory:")
        self.addCleanup(self.database.close)
        self.now = documented_now()
        columns = ", ".join(column_definition(row) for row in rows("### The table"))
        self.database.execute(f"CREATE TABLE orbel_jobs ({columns})")
        self.database.execute("CREATE INDEX orbel_jobs_next ON orbel_jobs (available_at, id)")

    def record(self, state, available_at):
        self.database.execute(
            "INSERT INTO orbel_jobs (id, name, payload, state, attempts, available_at, created_at) "
            f"VALUES ('job', 'orders.send_receipt', '{{}}', ?, 0, {available_at}, {self.now})",
            (state,),
        )

    def take(self, lease_id, attempts):
        statement = TAKE.format(now=self.now)
        return self.database.execute(statement, (lease_id, LEASE, "job", attempts)).rowcount

    def test_only_one_of_two_workers_takes_a_job(self):
        self.record("queued", self.now)

        self.assertEqual([self.take("first", 0), self.take("second", 0)], [1, 0])

    def test_a_job_whose_lease_ended_is_taken_again(self):
        self.record("running", f"{self.now} - 1")

        self.assertEqual(self.take("second", 0), 1)

    def test_a_job_is_not_taken_before_its_time(self):
        self.record("queued", f"{self.now} + 60")

        self.assertEqual(self.take("first", 0), 0)

    def test_a_failed_job_is_never_taken(self):
        self.record("failed", "NULL")

        self.assertEqual(self.take("first", 0), 0)


if __name__ == "__main__":
    unittest.main()
