import json

from application import EMAIL, HIGHEST_PRIORITY, LONGEST_TITLE
from case import ContractCase


class ErrorsTest(ContractCase):
    def test_accepts_an_input_at_its_limits(self):
        note = {"title": "a" * LONGEST_TITLE, "email": EMAIL, "priority": HIGHEST_PRIORITY}

        self.assert_data(self.client.post_json("/v1/notes", note), 201)

    def test_names_every_wrong_field_at_once(self):
        note = {"title": "a" * (LONGEST_TITLE + 1), "email": "nobody", "priority": HIGHEST_PRIORITY + 1}

        problem = self.assert_problem(self.client.post_json("/v1/notes", note), 422)

        # Every problem has a member called title, which says nothing of the field called title.
        written = json.dumps({member: value for member, value in problem.items() if member != "title"})
        unnamed = [field for field in note if field not in written]
        self.assertEqual(unnamed, [], "the problem names the three wrong fields")

    def test_refuses_an_unknown_address(self):
        self.assert_problem(self.client.send("GET", "/v1/unknown"), 404)

    def test_refuses_an_unknown_id(self):
        self.assert_problem(self.client.send("GET", "/v1/notes/999999999"), 404)

    def test_refuses_a_page_out_of_bounds(self):
        self.assert_problem(self.client.send("GET", "/v1/notes?page=0"), 400)

    def test_refuses_a_body_that_it_cannot_read(self):
        client = self.client.with_headers({"Content-Type": "application/json"})

        self.assert_problem(client.send("POST", "/v1/notes", b'{"title":'), 400)

    def test_refuses_a_body_that_is_not_json(self):
        client = self.client.with_headers({"Content-Type": "text/plain"})

        self.assert_problem(client.send("POST", "/v1/notes", b"Buy some bread"), 415)
