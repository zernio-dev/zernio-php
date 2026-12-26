"""Prepare the PHP generator input without changing the published spec."""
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


def prepare_schema(schema):
    # A null-only property otherwise becomes a non-nullable PHP class "Null".
    # An unconstrained property generates a nullable mixed field instead.
    for field in schema.get("properties", {}).values():
        if field.get("type") == "null":
            del field["type"]
        prepare_schema(field)
    for branch in schema.get("oneOf", []) + schema.get("anyOf", []):
        prepare_schema(branch)
    if isinstance(schema.get("items"), dict):
        prepare_schema(schema["items"])


spec = json.load(sys.stdin)
for schema in spec["components"]["schemas"].values():
    prepare_schema(schema)
    if schema.get("type") == "string" and "enum" in schema:
        schema["x-enum-varnames"] = list(enum_names(schema["enum"]))
json.dump(spec, sys.stdout, ensure_ascii=False)
