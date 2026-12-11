#!/usr/bin/env python3
"""Extract translatable strings from the theme into languages/build4u.pot.

A first-party extractor so the project does not need WP-CLI or gettext on the
build machine. It understands the WordPress gettext wrappers that appear in this
theme and keeps source references, so translators can find each string.

Usage:  python3 tools/make-pot.py
"""

import glob
import os
import re

DOMAIN = "build4u"
VERSION = "5.0.0"
OUT = "languages/build4u.pot"

PATTERN = re.compile(
    r"""(?:esc_html__|esc_attr__|esc_html_e|esc_attr_e|__|_e|_x|esc_html_x)"""
    r"""\(\s*(['"])(.*?)(?<!\\)\1\s*,\s*(['"])""" + DOMAIN + r"""\3""",
    re.S,
)


def escape(value: str) -> str:
    return value.replace("\\", "\\\\").replace('"', '\\"').replace("\n", "\\n")


def main() -> None:
    found: dict[str, list[tuple[str, int]]] = {}

    for path in sorted(glob.glob("**/*.php", recursive=True)):
        source = open(path, encoding="utf-8").read()
        for match in PATTERN.finditer(source):
            text = match.group(2)
            if not text.strip():
                continue
            line = source[: match.start()].count("\n") + 1
            found.setdefault(text, []).append((path.replace(os.sep, "/"), line))

    header = f'''# Copyright (C) 2026 ASRSBot Technology
# This file is distributed under the GPL-2.0-or-later license.
msgid ""
msgstr ""
"Project-Id-Version: Build4U {VERSION}\\n"
"Report-Msgid-Bugs-To: https://build4u.in/contact/\\n"
"Last-Translator: ASRSBot Technology <support@build4u.in>\\n"
"Language-Team: \\n"
"Language: en_IN\\n"
"MIME-Version: 1.0\\n"
"Content-Type: text/plain; charset=UTF-8\\n"
"Content-Transfer-Encoding: 8bit\\n"
"POT-Creation-Date: 2026-12-10 00:00+0000\\n"
"PO-Revision-Date: YEAR-MO-DA HO:MI+ZONE\\n"
"X-Generator: tools/make-pot.py (first-party extractor)\\n"
"X-Domain: {DOMAIN}\\n"
'''

    blocks = [header]
    for text, locations in found.items():
        for path, line in locations[:6]:
            blocks.append(f"#: {path}:{line}")
        blocks.append(f'msgid "{escape(text)}"')
        blocks.append('msgstr ""')
        blocks.append("")

    os.makedirs("languages", exist_ok=True)
    with open(OUT, "w", encoding="utf-8") as handle:
        handle.write("\n".join(blocks))

    print(f"{len(found)} strings, {sum(len(v) for v in found.values())} occurrences -> {OUT}")


if __name__ == "__main__":
    main()
