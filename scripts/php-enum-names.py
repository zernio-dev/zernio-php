"""Supply PHP identifiers for standalone string enums without changing wire values."""
import hashlib
import json
import re
import sys


def enum_names(values):
    used = set()
    for value in values:
        # Keep the existing PHP spellings, including partially ASCII labels.
        name = re.sub(r"[^A-Z0-9_]", "", value.upper().replace(" ", "_")).strip("_")
        if not name or name[0].isdigit() or name == "CLASS" or name in used:
            # A label-based fallback stays stable when translations are reordered.
            base = "VALUE_" + hashlib.sha256(value.encode()).hexdigest()[:12].upper()
            name = base
            suffix = 2
            while name in used:
                name = f"{base}_{suffix}"
                suffix += 1
        used.add(name)
        yield name


spec = json.load(sys.stdin)
for schema in spec["components"]["schemas"].values():
    if schema.get("type") == "string" and "enum" in schema:
        schema["x-enum-varnames"] = list(enum_names(schema["enum"]))
json.dump(spec, sys.stdout, ensure_ascii=False)
