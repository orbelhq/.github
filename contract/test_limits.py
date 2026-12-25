from application import REQUESTS_ALLOWED, WINDOW_SECONDS
from case import ContractCase, server_under_test


class LimitsTest(ContractCase):
    @classmethod
    def setUpClass(cls):
        # The tests share one count on the server, so they judge the same requests.
        client = server_under_test()
        answers = [client.send("GET", "/v1/limited") for _ in range(REQUESTS_ALLOWED + 1)]
        cls.within, cls.over = answers[:-1], answers[-1]

    def test_answers_the_requests_within_the_limit(self):
        self.assertEqual([answer.status for answer in self.within], [200] * REQUESTS_ALLOWED)

    def test_refuses_the_request_over_the_limit(self):
        self.assert_problem(self.over, 429)
        wait = self.over.headers.get("Retry-After", "")
        self.assertRegex(wait, r"^[0-9]+$")
        self.assertIn(int(wait), range(1, WINDOW_SECONDS + 1))
