from application import NOTES
from case import ContractCase


class ResponsesTest(ContractCase):
    def test_says_that_it_is_up_and_ready(self):
        for path in ("/health", "/ready"):
            with self.subTest(path=path):
                self.assertEqual(self.client.send("GET", path).status, 200)

    def test_answers_an_object_in_data(self):
        answer = self.client.send("GET", "/v1/notes/1")

        self.assertEqual(self.assert_data(answer), NOTES[0])

    def test_answers_a_page_with_its_meta(self):
        answer = self.client.send("GET", "/v1/notes?page=1&per_page=2")

        self.assertEqual(self.assert_data(answer), list(NOTES[:2]))
        meta = answer.json().get("meta", {})
        self.assertEqual(meta.get("page"), 1)
        self.assertGreaterEqual(meta.get("last_page", 0), 2)

    def test_says_where_a_created_object_is(self):
        note = {"title": "Buy some bread", "email": "ada@example.com", "priority": 3}

        answer = self.client.post_json("/v1/notes", note)

        created = self.assert_data(answer, 201)
        self.assertEqual(created, {"id": created.get("id"), **note})
        location = f"/v1/notes/{created['id']}"
        self.assertEqual(answer.headers["Location"], location)
        self.assertEqual(self.assert_data(self.client.send("GET", location)), created)

    def test_refuses_a_method_without_a_route(self):
        answer = self.client.send("DELETE", "/v1/notes")

        self.assert_problem(answer, 405)
        self.assert_allows(answer, {"GET", "POST"})
