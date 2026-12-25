import importlib.util
import sys
import unittest

from reference_schema import ROOT, rows

CORES = [f"{language}-framework" for language in ("php", "go", "rust", "node", "kotlin")]
CONCEPT = "Background jobs"


def load_checker():
    # A cache of bytecode in parity/ would be a new file of the repository.
    sys.dont_write_bytecode = True
    spec = importlib.util.spec_from_file_location("check", ROOT / "parity" / "check.py")
    checker = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(checker)
    return checker


class JobsParityTest(unittest.TestCase):
    def setUp(self):
        self.checker = load_checker()
        self.table = (ROOT / "parity" / "cores.md").read_text(encoding="utf-8")

    def cell(self, core):
        return self.checker.column_of(self.table, core)[CONCEPT]

    def test_notes_a_gap_for_each_core(self):
        for core in CORES:
            with self.subTest(core=core):
                self.assertRegex(self.cell(core), r"(?i)^gap: no .*jobs.* yet$")

    def test_the_checker_accepts_each_gap_without_a_file(self):
        for core in CORES:
            with self.subTest(core=core):
                self.assertEqual(list(self.checker.check_cell(CONCEPT, self.cell(core), [])), [])

    def test_the_checker_refuses_a_missing_module_without_a_gap(self):
        problems = list(self.checker.check_cell(CONCEPT, "`src/Jobs/`", []))

        self.assertEqual(problems, [f"{CONCEPT}: src/Jobs/ is missing"])

    def test_the_state_of_the_schema_lists_the_missing_module(self):
        missing = next(row for row in rows("## State") if "Background jobs" in row["Missing"])

        for language in ("PHP", "Go", "Rust", "Node.js", "Kotlin"):
            with self.subTest(language=language):
                self.assertIn(language, missing["Where"])


if __name__ == "__main__":
    unittest.main()
