import tempfile
import unittest
from pathlib import Path

import set_release_version


class ReleaseVersionTest(unittest.TestCase):
    def setUp(self):
        self.temp = tempfile.TemporaryDirectory()
        self.root = Path(self.temp.name)
        self.plugin = self.root / "api-education-events-manager.php"
        self.plugin.write_text("<?php\n/**\n * Plugin Name: Test\n * Version:           0.1.0\n */\n")

    def tearDown(self):
        self.temp.cleanup()

    def test_updates_plugin_header(self):
        set_release_version.update(self.root, "1.0.8")
        self.assertIn(" * Version:           1.0.8\n", self.plugin.read_text())
        self.assertEqual(set_release_version.current(self.root), "1.0.8")

    def test_rejects_invalid_version_without_writing(self):
        original = self.plugin.read_text()
        with self.assertRaisesRegex(ValueError, "Invalid release version"):
            set_release_version.update(self.root, "v1.0.8")
        self.assertEqual(self.plugin.read_text(), original)

    def test_rejects_missing_header(self):
        self.plugin.write_text("<?php\n")
        with self.assertRaisesRegex(ValueError, "exactly one Version header"):
            set_release_version.update(self.root, "1.0.8")


if __name__ == "__main__":
    unittest.main()
