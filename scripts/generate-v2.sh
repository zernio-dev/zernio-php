#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "$0")/.." && pwd)"
spec="${1:-$repo_root/openapi-v2.sdk.json}"
jar="${OPENAPI_GENERATOR_JAR:?set OPENAPI_GENERATOR_JAR to the openapi-generator-cli 7.23.0 jar}"
java_bin="${JAVA_BIN:-java}"
work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT

python3 "$repo_root/scripts/php-enum-names.py" < "$spec" > "$work/php-spec.json"

${GENERATOR_LOCK:+flock "$GENERATOR_LOCK"} "$java_bin" ${GENERATOR_JAVA_OPTS:--Xmx2500m} -jar "$jar" generate \
  -i "$work/php-spec.json" \
  -g php \
  -o "$work/out" \
  --skip-validate-spec \
  --global-property apiTests=false,modelTests=false,apiDocs=false,modelDocs=false \
  --additional-properties='invokerPackage=Zernio\V2,apiPackage=Api,modelPackage=Model,srcBasePath=lib' \
  > "$work/generate.log" 2>&1 || { tail -50 "$work/generate.log"; exit 1; }

python3 "$repo_root/scripts/fix-v2-models.py" "$work/out/lib"

target="$repo_root/lib/V2"
mkdir -p "$target"
rm -rf "$target/Api" "$target/Model"
cp -R "$work/out/lib/." "$target/"

table="$repo_root/lib/V2/Client/OperationTable.php"
{
  printf '<?php\n\nnamespace Zernio\\V2\\Client;\n\nfinal class OperationTable\n{\n    public const OPERATIONS = [\n'
  jq -r -f "$repo_root/scripts/operation-table.jq" "$spec"
  printf '    ];\n}\n'
} > "$table"

echo "v2 generated from $(jq -r '.info.version' "$spec"): $(ls "$target/Api" | wc -l) api classes, $(ls "$target/Model" | wc -l) models, $(grep -c "'operationId'" "$table") operations"
