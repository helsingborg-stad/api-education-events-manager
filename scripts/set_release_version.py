#!/usr/bin/env python3
"""Update the plugin header version, the only place the version is stored."""

import re
import sys
from pathlib import Path

HEADER = re.compile(r"(?m)^(\s*\* Version:\s+)(\d+\.\d+\.\d+)(\s*)$")


def current(root):
    match = HEADER.search((root / "api-education-events-manager.php").read_text())
    if not match:
        raise ValueError("Plugin header has no version")
    return match.group(2)


def update(root, version):
    if not re.fullmatch(r"\d+\.\d+\.\d+", version):
        raise ValueError(f"Invalid release version: {version}")
    plugin = root / "api-education-events-manager.php"
    text = plugin.read_text()
    if len(HEADER.findall(text)) != 1:
        raise ValueError("Expected exactly one Version header")
    plugin.write_text(HEADER.sub(lambda m: m.group(1) + version + m.group(3), text, count=1))


if __name__ == "__main__":
    try:
        if sys.argv[1] == "--current":
            print(current(Path.cwd()))
        else:
            update(Path.cwd(), sys.argv[1])
    except (ValueError, IndexError, OSError) as error:
        sys.exit(f"Could not update release version: {error}")
