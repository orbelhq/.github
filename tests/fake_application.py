"""A witness application in memory, that follows contract/APPLICATION.md."""

import json
import re
import sys
from dataclasses import dataclass, field
from email.message import Message
from http import HTTPStatus
from math import ceil
from urllib.parse import parse_qs
from uuid import uuid4

from reference_schema import ROOT

sys.path.insert(0, str(ROOT / "contract"))

from application import (
    EMAIL,
    HIGHEST_PRIORITY,
    LONGEST_TITLE,
    NOTES,
    PASSWORD,
    PROTECTED,
    PUBLIC,
    REQUESTS_ALLOWED,
    USER,
    WINDOW_SECONDS,
)

NOTE_ADDRESS = re.compile(r"/v1/notes/[1-9][0-9]*")
RULES = {
    "title": lambda title: isinstance(title, str) and 1 <= len(title) <= LONGEST_TITLE,
    "email": lambda email: isinstance(email, str) and "@" in email,
    "priority": lambda priority: isinstance(priority, int) and 1 <= priority <= HIGHEST_PRIORITY,
}


@dataclass(frozen=True)
class Request:
    method: str
    path: str
    query: str = ""
    headers: Message = field(default_factory=Message)
    body: bytes = b""

    def token(self):
        return self.headers.get("Authorization", "").removeprefix("Bearer ")


@dataclass(frozen=True)
class Reply:
    status: int
    content: dict | None = None
    headers: dict = field(default_factory=dict)


def success(content, status=200, headers=None):
    return Reply(status, content, {"Content-Type": "application/json", **(headers or {})})


def problem(status, headers=None, **members):
    request_id = str(uuid4())
    content = {
        "type": "about:blank",
        "title": HTTPStatus(status).phrase,
        "status": status,
        "instance": f"urn:orbel:request:{request_id}",
        **members,
    }
    own_headers = {"Content-Type": "application/problem+json", "X-Request-Id": request_id}

    return Reply(status, content, {**own_headers, **(headers or {})})


def unauthorized():
    return problem(401, {"WWW-Authenticate": "Bearer"})


def description():
    paths = {}
    for method, path in sorted(PUBLIC | PROTECTED):
        operation = {"security": [{"Session": []}]} if (method, path) in PROTECTED else {}
        paths.setdefault(path, {})[method.lower()] = operation

    return {
        "openapi": "3.1.0",
        "info": {"title": "Orbel contract", "version": "1.0.0"},
        "paths": paths,
        "components": {
            "securitySchemes": {"Session": {"type": "http", "scheme": "bearer"}},
            "schemas": {"PageMeta": {"type": "object"}},
        },
    }


class FakeApplication:
    def __init__(self):
        self._notes = list(NOTES)
        self._tokens = set()
        self._limited_requests = 0
        self._routes = {
            "/health": {"GET": self._say_up},
            "/ready": {"GET": self._say_up},
            "/openapi.json": {"GET": self._describe},
            "/v1/notes": {"GET": self._list_notes, "POST": self._create_note},
            "/v1/notes/{id}": {"GET": self._show_note},
            "/v1/sessions": {"POST": self._open_session},
            "/v1/sessions/renew": {"POST": self._renew_session},
            "/v1/sessions/current": {"DELETE": self._close_session},
            "/v1/me": {"GET": self._show_user},
            "/v1/limited": {"GET": self._answer_within_limit},
        }

    def operations(self):
        return {(method, path) for path, methods in self._routes.items() for method in methods}

    def answer(self, request):
        path = "/v1/notes/{id}" if NOTE_ADDRESS.fullmatch(request.path) else request.path
        methods = self._routes.get(path)
        if methods is None:
            return problem(404)
        if request.method not in methods:
            return problem(405, {"Allow": ", ".join(methods)})
        if (request.method, path) in PROTECTED and request.token() not in self._tokens:
            return unauthorized()

        return methods[request.method](request)

    def _say_up(self, _request):
        return success({"status": "ok"})

    def _describe(self, _request):
        return success(description())

    def _list_notes(self, request):
        query = parse_qs(request.query)
        page = int(query.get("page", ["1"])[0])
        per_page = int(query.get("per_page", ["20"])[0])
        if page < 1 or per_page < 1:
            return problem(400)

        start = (page - 1) * per_page
        meta = {"page": page, "last_page": ceil(len(self._notes) / per_page)}

        return success({"data": self._notes[start : start + per_page], "meta": meta})

    def _show_note(self, request):
        position = int(request.path.rsplit("/", 1)[1]) - 1
        if position >= len(self._notes):
            return problem(404)

        return success({"data": self._notes[position]})

    def _create_note(self, request):
        if request.headers.get_content_type() != "application/json":
            return problem(415)
        try:
            params = json.loads(request.body)
        except ValueError:
            return problem(400)
        wrong = [name for name, accepts in RULES.items() if not accepts(params.get(name))]
        if wrong:
            return problem(422, errors=[{"field": name} for name in wrong])

        return self._keep_note({name: params[name] for name in RULES})

    def _keep_note(self, params):
        note = {"id": len(self._notes) + 1, **params}
        self._notes.append(note)

        return success({"data": note}, 201, {"Location": f"/v1/notes/{note['id']}"})

    def _open_session(self, request):
        if json.loads(request.body) != {"email": EMAIL, "password": PASSWORD}:
            return unauthorized()

        return self._give_token()

    def _renew_session(self, request):
        self._tokens.remove(request.token())

        return self._give_token()

    def _give_token(self):
        token = str(uuid4())
        self._tokens.add(token)

        return success({"data": {"token": token}})

    def _close_session(self, request):
        self._tokens.remove(request.token())

        return Reply(204)

    def _show_user(self, _request):
        return success({"data": USER})

    def _answer_within_limit(self, _request):
        self._limited_requests += 1
        if self._limited_requests > REQUESTS_ALLOWED:
            return problem(429, {"Retry-After": str(WINDOW_SECONDS)})

        return success({"data": {"answered": True}})
