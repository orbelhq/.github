"""Serves the fake application on http://127.0.0.1:8000: python3 tests/fake_server.py"""

import json
from http.server import BaseHTTPRequestHandler, HTTPServer
from urllib.parse import urlsplit

from fake_application import FakeApplication, Request

HOST = "127.0.0.1"
PORT = 8000


def server_of(answer, port):
    class Handler(BaseHTTPRequestHandler):
        def respond(self):
            reply = answer(self.read_request())

            self.send_response(reply.status)
            for name, value in reply.headers.items():
                self.send_header(name, value)
            self.end_headers()
            if reply.content is not None:
                self.wfile.write(json.dumps(reply.content).encode())

        def read_request(self):
            target = urlsplit(self.path)
            body = self.rfile.read(int(self.headers.get("Content-Length", 0)))

            return Request(self.command, target.path, target.query, self.headers, body)

        do_GET = do_POST = do_DELETE = respond

    return HTTPServer((HOST, port), Handler)


if __name__ == "__main__":
    server_of(FakeApplication().answer, PORT).serve_forever()
