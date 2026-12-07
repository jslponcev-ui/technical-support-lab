import importlib.util
import csv
import io
import sqlite3
import unittest
from pathlib import Path

ROOT = Path(__file__).parent

def load(path):
    spec = importlib.util.spec_from_file_location(path.replace("/", "_"), ROOT / path)
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module

support = load("diagnose.py")

class SupportTests(unittest.TestCase):
    def test_http_503(self):
        self.assertEqual(support.diagnose(503,"60")["retry_after"],"60")
    def test_permissions_and_routing(self):
        self.assertEqual(support.diagnose(403)["category"],"access")
        self.assertEqual(support.diagnose(404)["category"],"routing")
    def test_invalid(self):
        for value in (True,0,600,"503"):
            with self.assertRaises(ValueError):
                support.diagnose(value)


