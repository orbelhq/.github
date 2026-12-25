import unittest

from reference_schema import ROOT, rows
from test_jobs_parity import CORES, load_checker

CONCEPT = "ORM of a project"
LANGUAGES = ["PHP", "Go", "Rust", "Node.js", "Kotlin"]
CONNECTIONS = ["`PDO`", "`*sql.Tx`", "`sqlx` connection", "driver client", "`java.sql.Connection`"]


class OrmParityTest(unittest.TestCase):
    def setUp(self):
        self.checker = load_checker()
        self.table = (ROOT / "parity" / "cores.md").read_text(encoding="utf-8")

    def cell(self, core):
        return self.checker.column_of(self.table, core)[CONCEPT]

    def test_notes_the_gap_of_each_language(self):
        for core, connection in zip(CORES, CONNECTIONS):
            with self.subTest(core=core):
                self.assertRegex(self.cell(core), r"^gap: not proven yet that an ORM gets ")
                self.assertIn(connection, self.cell(core))

    def test_each_gap_reads_the_cause_where_the_schema_says(self):
        causes = {
            row["Language"]: self.checker.paths_in(row["Where the cause of an error is read"])[0]
            for row in rows("### The connection of the open transaction")
        }

        for core, language in zip(CORES, LANGUAGES):
            with self.subTest(core=core):
                self.assertIn(f"`{causes[language]}`", self.cell(core))

    def test_the_checker_accepts_each_gap_without_a_file(self):
        for core in CORES:
            with self.subTest(core=core):
                self.assertEqual(list(self.checker.check_cell(CONCEPT, self.cell(core), [])), [])

    def test_the_state_of_the_schema_lists_what_is_not_proven(self):
        missing = next(row for row in rows("## State") if "The ORM of a project" in row["Missing"])

        for language in LANGUAGES:
            with self.subTest(language=language):
                self.assertIn(language, missing["Where"])


if __name__ == "__main__":
    unittest.main()
