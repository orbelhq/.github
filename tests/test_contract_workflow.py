import os
import re
import subprocess
import textwrap
import unittest

from fake_server import HOST, PORT
from reference_schema import ROOT

WORKFLOWS = ROOT / ".github" / "workflows"
VERSION_CHECK = re.compile(r"name: The version is a full commit[\s\S]*?run: \|\n((?: {10}.*\n)+)")
INPUT = re.compile(r"^      (\w+):\n        description:", re.MULTILINE)
FULL_COMMIT = "0123456789abcdef0123456789abcdef01234567"


class ContractWorkflowTest(unittest.TestCase):
    def setUp(self):
        self.workflow = (WORKFLOWS / "contract.yml").read_text(encoding="utf-8")

    def check_version(self, version):
        script = textwrap.dedent(VERSION_CHECK.search(self.workflow).group(1))

        return subprocess.run(["bash", "-c", script], env={**os.environ, "VERSION": version}, capture_output=True)

    def test_another_repository_can_call_it_with_a_command_or_an_address(self):
        self.assertIn("\n  workflow_call:\n", self.workflow)
        self.assertEqual(INPUT.findall(self.workflow), ["version", "command", "url"])
        self.assertIn(f"default: http://{HOST}:{PORT}\n", self.workflow)
        self.assertIn("CONTRACT_URL: ${{ inputs.url }}", self.workflow)
        self.assertIn("if: inputs.command != ''", self.workflow)
        self.assertIn("COMMAND: ${{ inputs.command }}", self.workflow)

    def test_runs_the_suite_of_the_version_asked_for(self):
        self.assertIn("repository: orbelhq/.github\n          ref: ${{ inputs.version }}\n", self.workflow)
        self.assertIn("--start-directory suite/contract", self.workflow)

    def test_accepts_a_full_commit_as_a_version(self):
        self.assertEqual(self.check_version(FULL_COMMIT).returncode, 0)

    def test_refuses_a_version_that_can_move(self):
        for version in ("", "main", "v1.0.0", FULL_COMMIT[:7], f"{FULL_COMMIT}0"):
            with self.subTest(version=version):
                self.assertEqual(self.check_version(version).returncode, 1)

    def test_the_ci_of_this_repository_calls_it(self):
        caller = (WORKFLOWS / "contract-tests.yml").read_text(encoding="utf-8")

        self.assertIn("uses: ./.github/workflows/contract.yml\n", caller)
        self.assertIn("command: python3 tests/fake_server.py\n", caller)


if __name__ == "__main__":
    unittest.main()
