import pathlib
import re
import sys

root = pathlib.Path(__file__).resolve().parent.parent
readme_path = root / "README.md"
section = (root / "scripts" / "readme-v2.md").read_text().rstrip() + "\n\n"
readme = readme_path.read_text()
readme = re.sub(r"\n## v2\n.*?(?=\n## )", "\n", readme, flags=re.DOTALL)
match = re.search(r"\n## (?!Installation)", readme[readme.find("## Installation"):])
if "## Installation" not in readme or match is None:
    sys.exit("README.md has no Installation section followed by another section")
insert_at = readme.find("## Installation") + match.start() + 1
readme_path.write_text(readme[:insert_at] + section + readme[insert_at:])
