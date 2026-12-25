import sys
import unittest

from reference_schema import ROOT

sys.path.insert(0, str(ROOT / "contract"))

from client import Client


class ContractClientTest(unittest.TestCase):
    def test_refuses_what_is_not_the_address_of_a_server(self):
        for url in ("", "127.0.0.1:8000", "ftp://127.0.0.1", "http://", "http://127.0.0.1:8000/api"):
            with self.subTest(url=url), self.assertRaises(ValueError):
                Client(url)


if __name__ == "__main__":
    unittest.main()
