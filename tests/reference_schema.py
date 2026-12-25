from itertools import groupby
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SCHEMA = ROOT / "docs" / "architecture" / "REFERENCE-SCHEMA.md"
DATABASES = ("SQLite", "PostgreSQL", "MySQL")


def section(heading):
    lines = SCHEMA.read_text(encoding="utf-8").splitlines()
    level = heading.index(" ")
    body = []
    for line in lines[lines.index(heading) + 1 :]:
        marks = len(line) - len(line.lstrip("#"))
        if 0 < marks <= level and line[marks : marks + 1] == " ":
            break
        body.append(line)
    return "\n".join(body)


def rows(heading):
    [table] = tables(heading)
    return table


def tables(heading):
    blocks = groupby(section(heading).splitlines(), key=lambda line: line.startswith("|"))
    return [rows_of(block) for is_table, block in blocks if is_table]


def rows_of(lines):
    header, _, *values = [[cell.strip() for cell in line.strip("|").split("|")] for line in lines]
    return [dict(zip(header, value)) for value in values]


def plain(cell):
    return cell.replace("`", "").replace("*", "")
