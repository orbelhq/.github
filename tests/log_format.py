import json

from jsonschema import Draft202012Validator

from reference_schema import ROOT, rows_of

PAGE = ROOT / "docs" / "architecture" / "LOG-FORMAT.md"
FOLDER = ROOT / "docs" / "architecture" / "log-format"


def section(heading):
    return PAGE.read_text(encoding="utf-8").split(f"\n{heading}\n")[1].split("\n## ")[0]


def rows(heading):
    return rows_of(line for line in section(heading).splitlines() if line.startswith("|"))


def read_json(name):
    return json.loads((FOLDER / name).read_text(encoding="utf-8"))


SCHEMA = read_json("log-line.schema.json")
VALID = read_json("valid.json")
INVALID = read_json("invalid.json")


def fields_of(error):
    if error.absolute_path:
        return {error.absolute_path[0]}
    return set(SCHEMA["required"]) ^ set(error.instance)


def broken_fields(line):
    errors = Draft202012Validator(SCHEMA).iter_errors(line)
    return set().union(*(fields_of(error) for error in errors))
