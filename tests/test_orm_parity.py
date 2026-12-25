import unittest

from reference_schema import ROOT, rows
from test_jobs_parity import CORES, load_checker

CONCEPT = "ORM of a project"
LANGUAGES = dict(zip(CORES, ["PHP", "Go", "Rust", "Node.js", "Kotlin"]))
PROVEN = "node-framework"
# What an ORM gets, for each core that has not proven it yet.
GAPS = {
    "php-framework": "`PDO`",
    "go-framework": "`*sql.Tx`",
    "rust-framework": "`sqlx` connection",
    "kotlin-framework": "`java.sql.Connection`",
}


class OrmParityTest(unittest.TestCase):
    def setUp(self):
        self.checker = load_checker()
        self.table = (ROOT / "parity" / "cores.md").read_text(encoding="utf-8")

    def cell(self, core):
        return self.checker.column_of(self.table, core)[CONCEPT]

    def test_the_cores_with_a_gap_and_the_proven_one_are_all_the_cores(self):
        self.assertEqual({*GAPS, PROVEN}, set(CORES))

    def test_names_the_file_of_the_core_that_lends_its_connection(self):
        files = ["src/database/loan.ts"]

        self.assertNotIn("gap:", self.cell(PROVEN))
        self.assertEqual(list(self.checker.check_cell(CONCEPT, self.cell(PROVEN), files)), [])
        self.assertNotEqual(list(self.checker.check_cell(CONCEPT, self.cell(PROVEN), [])), [])

    def test_notes_the_gap_of_each_other_language(self):
        for core, connection in GAPS.items():
            with self.subTest(core=core):
                self.assertRegex(self.cell(core), r"^gap: not proven yet that an ORM gets ")
                self.assertIn(connection, self.cell(core))

    def test_each_gap_reads_the_cause_where_the_schema_says(self):
        causes = {
            row["Language"]: self.checker.paths_in(row["Where the cause of an error is read"])[0]
            for row in rows("### The connection of the open transaction")
        }

        for core in GAPS:
            with self.subTest(core=core):
                self.assertIn(f"`{causes[LANGUAGES[core]]}`", self.cell(core))

    def test_the_checker_accepts_each_gap_without_a_file(self):
        for core in GAPS:
            with self.subTest(core=core):
                self.assertEqual(list(self.checker.check_cell(CONCEPT, self.cell(core), [])), [])

    def test_the_state_of_the_schema_lists_what_is_not_proven(self):
        missing = next(row for row in rows("## State") if "The ORM of a project" in row["Missing"])

        for core, language in LANGUAGES.items():
            with self.subTest(language=language):
                self.assertEqual(language in missing["Where"], core in GAPS)


if __name__ == "__main__":
    unittest.main()
