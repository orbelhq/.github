from application import PROTECTED, PUBLIC
from case import ContractCase

METHODS = {"get", "post", "put", "patch", "delete"}


def operations_of(document):
    return {
        (method.upper(), path): operation
        for path, methods in document.get("paths", {}).items()
        for method, operation in methods.items()
        if method in METHODS
    }


def asks_for_a_session(operation):
    return any("Session" in requirement for requirement in operation.get("security", []))


class OpenApiTest(ContractCase):
    def description(self):
        return self.assert_json(self.client.send("GET", "/openapi.json"), 200)

    def test_is_an_openapi_3_1_document(self):
        document = self.description()

        self.assertEqual(document.get("openapi"), "3.1.0")
        self.assertNotIn("tags", document)
        components = document.get("components", {})
        self.assertIn("Session", components.get("securitySchemes", {}))
        self.assertIn("PageMeta", components.get("schemas", {}))

    def test_describes_every_address(self):
        described = operations_of(self.description()).keys()

        self.assertEqual((PUBLIC | PROTECTED) - described, set())

    def test_says_which_addresses_ask_for_a_session(self):
        operations = operations_of(self.description())

        protected = {address for address, operation in operations.items() if asks_for_a_session(operation)}
        self.assertEqual(protected, PROTECTED)

    def test_refuses_to_change_the_description(self):
        answer = self.client.send("DELETE", "/openapi.json")

        self.assert_problem(answer, 405)
        self.assert_allows(answer, {"GET"})
