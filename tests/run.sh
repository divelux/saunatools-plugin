#!/bin/sh
# 1. Compares the PHP port (classes/Heater.php, classes/Temperature.php) with the JavaScript original
#    (tests/reference/heater.js), about 72,700 cases, every field exact.
# 2. Checks the view models behind the component partials.
# Needs node and either php on PATH or docker (php:cli image).
set -e
cd "$(dirname "$0")/.."
REF=${TMPDIR:-/tmp}/saunatools_reference.jsonl
node tests/make_reference.js > "$REF"
if command -v php >/dev/null 2>&1; then
  php -d memory_limit=512M tests/heater_test.php "$REF"
  php tests/view_test.php
else
  docker run --rm --network none -v "$PWD":/app:ro -v "$REF":/ref.jsonl:ro -w /app php:cli sh -c 'php -d memory_limit=512M tests/heater_test.php /ref.jsonl && php tests/view_test.php'
fi
