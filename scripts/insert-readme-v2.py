import pathlib
import re
import sys

root = pathlib.Path(__file__).resolve().parent.parent
readme_path = root / "README.md"
section = (root / "scripts" / "readme-v2.md").read_text().rstrip() + "\n\n"
readme = readme_path.read_text()
readme = re.sub(r"\n## v2\n.*?(?=\n## )", "\n", readme, flags=re.DOTALL)
# The upstream generator writes the v1 spec description and example.
if "## Installation" in readme:
    readme = "# Zernio\n\nUse [API v2](https://api.zernio.com/v2) for new integrations. See the [v2 operations](https://zernio.com/openapi-v2.json).\n\n" + readme[readme.index("## Installation"):]
readme = readme.replace("## Getting Started\n", "## Getting Started with the legacy v1 client\n")
readme = readme.replace("## API Endpoints\n", "## API v1 endpoints\n")
match = re.search(r"\n## (?!Installation)", readme[readme.find("## Installation"):])
if "## Installation" not in readme or match is None:
    sys.exit("README.md has no Installation section followed by another section")
insert_at = readme.find("## Installation") + match.start() + 1
readme_path.write_text(readme[:insert_at].rstrip() + "\n\n" + section + readme[insert_at:])
