"""What the tests of every theme share: the server under test, and the two forms of an answer."""

import os
import unittest

from client import Client


def server_under_test():
    return Client(os.environ["CONTRACT_URL"])


class ContractCase(unittest.TestCase):
    def setUp(self):
        self.client = server_under_test()

    def assert_json(self, answer, status):
        self.assertEqual(answer.status, status, answer.body)
        self.assertEqual(answer.headers.get_content_type(), "application/json")

        return answer.json()

    def assert_data(self, answer, status=200):
        content = self.assert_json(answer, status)
        self.assertIn("data", content)

        return content["data"]

    def assert_problem(self, answer, status):
        self.assertEqual(answer.status, status, answer.body)
        self.assertEqual(answer.headers.get_content_type(), "application/problem+json")
        problem = answer.json()
        self.assertEqual(problem.get("status"), status)
        self.assertTrue(problem.get("title"), "a problem has a title")
        self.assertEqual(problem.get("instance"), f"urn:orbel:request:{answer.headers['X-Request-Id']}")

        return problem

    def assert_allows(self, answer, methods):
        allowed = {method.strip() for method in answer.headers.get("Allow", "").split(",")}
        self.assertEqual(methods - allowed, set(), "Allow names the methods of the address")
