"""What the suite expects of the witness application, that APPLICATION.md describes."""

EMAIL = "ada@example.com"
PASSWORD = "correct horse battery staple"
USER = {"id": 1, "email": EMAIL}

NOTES = (
    {"id": 1, "title": "Water the plants", "email": "ada@example.com", "priority": 2},
    {"id": 2, "title": "Call the bank", "email": "grace@example.com", "priority": 5},
    {"id": 3, "title": "Book the train", "email": "alan@example.com", "priority": 1},
)
LONGEST_TITLE = 100
HIGHEST_PRIORITY = 5

REQUESTS_ALLOWED = 3
WINDOW_SECONDS = 60

PUBLIC = {
    ("GET", "/v1/notes"),
    ("POST", "/v1/notes"),
    ("GET", "/v1/notes/{id}"),
    ("POST", "/v1/sessions"),
    ("GET", "/v1/limited"),
}
PROTECTED = {
    ("POST", "/v1/sessions/renew"),
    ("DELETE", "/v1/sessions/current"),
    ("GET", "/v1/me"),
}
