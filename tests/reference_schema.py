from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SCHEMA = ROOT / "docs" / "architecture" / "REFERENCE-SCHEMA.md"
DATABASES = ("SQLite", "PostgreSQL", "MySQL")


def section(heading, page=SCHEMA):
    lines = page.read_text(encoding="utf-8").splitlines()
    level = heading.index(" ")
    body = []
    for line in lines[lines.index(heading) + 1 :]:
        marks = len(line) - len(line.lstrip("#"))
        if 0 < marks <= level and line[marks : marks + 1] == " ":
            break
        body.append(line)
    return "\n".join(body)


def rows(heading, page=SCHEMA):
    cells = [
        [cell.strip() for cell in line.strip("|").split("|")]
        for line in section(heading, page).splitlines()
        if line.startswith("|")
    ]
    header, _, *values = cells
    return [dict(zip(header, value)) for value in values]


def plain(cell):
    return cell.replace("`", "").replace("*", "")
