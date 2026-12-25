from application import EMAIL, PASSWORD, USER
from case import ContractCase


class SessionsTest(ContractCase):
    def token_in(self, answer):
        token = self.assert_data(answer).get("token")
        self.assertTrue(token, "the answer holds a token")

        return token

    def open_session(self):
        answer = self.client.post_json("/v1/sessions", {"email": EMAIL, "password": PASSWORD})

        return self.client.with_token(self.token_in(answer))

    def assert_unauthorized(self, answer):
        self.assert_problem(answer, 401)
        self.assertRegex(answer.headers.get("WWW-Authenticate", ""), r"^Bearer\b")

    def test_opens_a_session(self):
        session = self.open_session()

        self.assertEqual(self.assert_data(session.send("GET", "/v1/me")), USER)

    def test_renews_a_session(self):
        session = self.open_session()

        renewed = self.client.with_token(self.token_in(session.send("POST", "/v1/sessions/renew")))

        self.assertEqual(self.assert_data(renewed.send("GET", "/v1/me")), USER)
        self.assert_unauthorized(session.send("GET", "/v1/me"))

    def test_closes_a_session(self):
        session = self.open_session()

        self.assertEqual(session.send("DELETE", "/v1/sessions/current").status, 204)

        self.assert_unauthorized(session.send("GET", "/v1/me"))

    def test_refuses_a_request_without_a_session(self):
        self.assert_unauthorized(self.client.send("GET", "/v1/me"))
        self.assert_unauthorized(self.client.with_token("unknown").send("GET", "/v1/me"))

    def test_refuses_a_wrong_password(self):
        answer = self.client.post_json("/v1/sessions", {"email": EMAIL, "password": "a wrong password"})

        self.assert_unauthorized(answer)
