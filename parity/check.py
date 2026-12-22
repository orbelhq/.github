"""Checks a repository against its column of a parity table.

Usage: python3 parity/check.py TABLE COLUMN FOLDER

A cell names the files of one concept between backquotes: `src/Cache/` for a folder, `*` for any part of a name.
A note may follow them, and is required when there is none:

- `idiom:` the difference comes from the language or its official tools;
- `gap:` the difference is a drift to fix. The files it names may be missing.

The check fails when a named file is missing, when a file of the repository is in no cell, when a cell is empty, and
when a file for one AI tool does more than point to AGENTS.md.
"""

import re
import subprocess
import sys
from pathlib import Path

NOTE = re.compile(r"\b(idiom|gap): *(.*)")
POINTERS = ("CLAUDE.md", ".github/copilot-instructions.md", ".cursor/rules/project.mdc")
POINTER_LINES = 10


def column_of(table, column):
    rows = [[cell.strip() for cell in line.strip().strip("|").split("|")] for line in table.splitlines() if line.startswith("|")]
    header, _, *concepts = rows
    position = header.index(column)
    return {row[0]: row[position] for row in concepts}


def paths_in(text):
    return re.findall(r"`([^`]+)`", text)


def pattern_of(path):
    end = ".*" if path.endswith("/") else ""
    return re.compile(re.escape(path).replace(r"\*", "[^/]*") + end)


def check_cell(concept, cell, files):
    note = NOTE.search(cell)
    required = paths_in(cell[: note.start()] if note else cell)
    if not required and not (note and note[2]):
        yield f"{concept}: the cell names no file and gives no reason"
    for path in required:
        if not any(pattern_of(path).fullmatch(file) for file in files):
            yield f"{concept}: {path} is missing"


def check_coverage(cells, files):
    known = [pattern_of(path) for cell in cells.values() for path in paths_in(cell)]
    for file in files:
        if not any(pattern.fullmatch(file) for pattern in known):
            yield f"{file} is in no concept of the parity table: every version has it, or the table says why not"


def check_pointers(folder):
    for name in POINTERS:
        pointer = folder / name
        lines = pointer.read_text().splitlines() if pointer.is_file() else []
        if len(lines) > POINTER_LINES or not any("AGENTS.md" in line for line in lines):
            yield f"{name} must only point to AGENTS.md, in {POINTER_LINES} lines at most"


def main(table, column, folder):
    listed = subprocess.run(["git", "-C", folder, "ls-files", "-z"], capture_output=True, text=True, check=True)
    files = [file for file in listed.stdout.split("\0") if file]
    cells = column_of(Path(table).read_text(), column)
    problems = [problem for concept, cell in cells.items() for problem in check_cell(concept, cell, files)]
    problems += [*check_coverage(cells, files), *check_pointers(Path(folder))]
    for concept, cell in cells.items():
        note = NOTE.search(cell)
        if note and note[1] == "gap":
            print(f"::warning::{column}, {concept}: {note[2]}")
    for problem in problems:
        print(f"::error::{column}, {problem}")
    print(f"{column}: {len(cells)} concepts, {len(files)} files, {len(problems)} problems")
    return min(len(problems), 1)


if __name__ == "__main__":
    sys.exit(main(*sys.argv[1:]))
