#!/usr/bin/env bash
# Syntax-check every PHP file, then render the page once and make sure it is complete.
set -euo pipefail
cd "$(dirname "$0")/.."

status=0
while IFS= read -r -d '' f; do
  if ! php -l "$f" >/dev/null; then php -l "$f"; status=1; fi
done < <(find . -name '*.php' -not -path './.git/*' -print0)
[ $status -eq 0 ] || { echo "PHP syntax errors found"; exit 1; }
echo "PHP syntax OK ($(find . -name '*.php' -not -path './.git/*' | wc -l) files)"

html="$(php -d display_errors=1 -d error_reporting=-1 index.php)"
grep -q '</html>' <<<"$html" || { echo "Page did not render to the end"; exit 1; }
if grep -qiE '(Warning|Notice|Deprecated|Fatal error):' <<<"$html"; then
  echo "PHP warnings in the rendered page"; exit 1
fi
echo "Page renders cleanly ($(wc -c <<<"$html") bytes)"
