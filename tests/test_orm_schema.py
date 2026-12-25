import unittest

from reference_schema import SCHEMA, plain, rows, section

ORM_HEADING = "## The ORM of a project"
LANGUAGES = ["PHP", "Go", "Rust", "Node.js", "Kotlin"]


def prose(heading):
    return " ".join(section(heading).split())


class OneContractTest(unittest.TestCase):
    def test_holds_in_one_section(self):
        lines = SCHEMA.read_text(encoding="utf-8").splitlines()

        headings = [line for line in lines if line.startswith("#") and "ORM" in line]

        self.assertEqual(headings, [ORM_HEADING])

    def test_covers_each_subject_of_the_contract(self):
        subjects = [line for line in section(ORM_HEADING).splitlines() if line.startswith("### ")]

        self.assertEqual(
            subjects,
            [
                "### The connection of the open transaction",
                "### The errors of the database",
                "### One rule for the migrations",
                "### Its place in the code",
                "### What Orbel keeps for itself",
                "### To check in each core",
            ],
        )

    def test_is_the_same_in_the_five_languages(self):
        self.assertIn("the same in PHP, Go, Rust, Node.js and Kotlin", prose(ORM_HEADING))

    def test_the_roles_point_to_the_section(self):
        role = next(row for row in rows("## Roles: from the core to the project") if row["Concept"] == "ORM")

        self.assertIn("(#the-orm-of-a-project)", role["Rule"])


class ConnectionTest(unittest.TestCase):
    heading = "### The connection of the open transaction"

    def test_says_for_each_language_what_it_gives_and_where_the_cause_is(self):
        table = rows(self.heading)

        self.assertEqual([row["Language"] for row in table], LANGUAGES)
        for row in table:
            with self.subTest(language=row["Language"]):
                self.assertTrue(row["What `connection` gives"])
                self.assertTrue(row["Where the cause of an error is read"])

    def test_leaves_the_transaction_to_the_core(self):
        rules = prose(self.heading)

        self.assertIn("asking for it is an error of the program", rules)
        self.assertIn("The core opens, commits and rolls back.", rules)


class DatabaseErrorsTest(unittest.TestCase):
    heading = "### The errors of the database"

    def test_answers_a_wrapped_failure_as_one_of_the_core(self):
        answers = {row["Failure, wrapped or not"]: plain(row["Answer"]) for row in rows(self.heading)}

        self.assertEqual(
            answers,
            {
                "Down, too many connections, a lock or a deadlock": "503 with Retry-After",
                "The connection broke before the answer": "503 without it",
                "A unique constraint, or a foreign key": "409",
                "Any other, or an ORM that drops the cause": "500, logged",
            },
        )

    def test_leaves_the_422_to_who_knows_the_field(self):
        rules = prose(self.heading)

        self.assertIn("Only a table of the core knows it", rules)
        self.assertIn("A service that knows the field throws `taken` itself.", rules)

    def test_reads_the_error_of_the_driver_through_the_causes(self):
        rules = prose(self.heading)

        self.assertIn("the error of the driver in the whole chain of causes", rules)
        self.assertIn("never the text of a message, nor a type of an ORM", rules)


class MigrationsTest(unittest.TestCase):
    def test_only_orbel_migrate_changes_the_tables(self):
        rule = prose("### One rule for the migrations")

        self.assertIn("Only `orbel migrate` changes the tables", rule)
        self.assertIn("The ORM never creates nor changes a table", rule)


class PlaceInTheCodeTest(unittest.TestCase):
    def test_keeps_the_queries_in_the_storage_of_each_form(self):
        table = rows("### Its place in the code")

        queries = {row["Form of the domain"]: plain(row["Queries of the ORM"]) for row in table}

        self.assertEqual(
            queries,
            {
                "Flat": "service, or a file of its own that service calls",
                "In layers": "infrastructure, in the adapter of a port",
            },
        )


class TablesOfOrbelTest(unittest.TestCase):
    heading = "### What Orbel keeps for itself"

    def test_names_the_tables_of_the_core(self):
        kept = " ".join(plain(row["Tables"]) for row in rows(self.heading))

        for tables in (
            "Sessions",
            "Idempotency keys",
            "Counters of the limits of requests",
            "orbel_jobs",
            "orbel_job_schedules",
            "orbel_job_workers",
            "history of the migrations",
        ):
            with self.subTest(tables=tables):
                self.assertIn(tables, kept)

    def test_leaves_them_out_of_the_orm(self):
        rules = prose(self.heading)

        self.assertIn("the core, which alone reads and writes them", rules)
        self.assertIn("The ORM maps none of them", rules)


if __name__ == "__main__":
    unittest.main()
