import json

from jsonschema import Draft202012Validator

from reference_schema import ROOT

PAGE = ROOT / "docs" / "architecture" / "LOG-FORMAT.md"
FOLDER = ROOT / "docs" / "architecture" / "log-format"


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
