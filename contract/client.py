"""Sends the requests of the suite. It follows no redirection: the suite judges the first answer."""

import json
from contextlib import closing
from dataclasses import dataclass
from http.client import HTTPConnection, HTTPMessage, HTTPSConnection
from urllib.parse import urlsplit

CONNECTIONS = {"http": HTTPConnection, "https": HTTPSConnection}
TIMEOUT_SECONDS = 10


@dataclass(frozen=True)
class Answer:
    status: int
    headers: HTTPMessage
    body: bytes

    def json(self):
        return json.loads(self.body)


class Client:
    def __init__(self, url, headers=None):
        address = urlsplit(url)
        if address.scheme not in CONNECTIONS or not address.hostname or address.path not in ("", "/"):
            raise ValueError(f"{url!r} is not the address of a server, such as http://127.0.0.1:8000")

        self._url = url
        self._address = address
        self._headers = headers or {}

    def with_headers(self, headers):
        return Client(self._url, {**self._headers, **headers})

    def with_token(self, token):
        return self.with_headers({"Authorization": f"Bearer {token}"})

    def send(self, method, path, body=None):
        connection = CONNECTIONS[self._address.scheme](self._address.netloc, timeout=TIMEOUT_SECONDS)
        with closing(connection):
            connection.request(method, path, body, self._headers)
            response = connection.getresponse()

            return Answer(response.status, response.headers, response.read())

    def post_json(self, path, content):
        client = self.with_headers({"Content-Type": "application/json"})

        return client.send("POST", path, json.dumps(content).encode())
