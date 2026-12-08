import pathlib
import re
import sys

# The generator hardcodes "OpenAPI-Generator/<ver>/PHP" as the v1 default
# User-Agent. Set it to zernio-php/<installed version> (lib/UserAgent.php) in
# the generated Configuration constructor; setUserAgent() still overrides it.
root = pathlib.Path(__file__).resolve().parent.parent
config_path = root / "lib" / "Configuration.php"
line = "        $this->userAgent = \\Zernio\\UserAgent::get();\n"
config = config_path.read_text()
if line in config:
    sys.exit(0)
config, count = re.subn(r"(\n    public function __construct\(\)\n    \{\n)", lambda m: m.group(1) + line, config, count=1)
if count != 1:
    sys.exit("lib/Configuration.php has no __construct() to patch the User-Agent into")
config_path.write_text(config)
