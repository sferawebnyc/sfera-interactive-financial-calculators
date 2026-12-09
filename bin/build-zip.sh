#!/usr/bin/env bash
#
# Builds dist/sfera-interactive-financial-calculators.zip: the plugin as WordPress.org
# receives it, without the files listed in .distignore.
#
# Usage: bin/build-zip.sh
#
# Upload this zip for the first WordPress.org review. After approval, the
# GitHub workflow in .github/workflows/deploy.yml publishes tagged releases.

set -euo pipefail

SLUG="sfera-interactive-financial-calculators"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BUILD="$ROOT/dist/build"

# Header version, readme stable tag, and constant must agree.
HEADER_VERSION="$(sed -n 's/^ \* Version:[[:space:]]*//p' "$ROOT/$SLUG.php")"
STABLE_TAG="$(sed -n 's/^Stable tag:[[:space:]]*//p' "$ROOT/readme.txt")"
CONSTANT_VERSION="$(sed -n "s/^define('SFCALC_VERSION', '\(.*\)');/\1/p" "$ROOT/$SLUG.php")"

if [[ "$HEADER_VERSION" != "$STABLE_TAG" || "$HEADER_VERSION" != "$CONSTANT_VERSION" ]]; then
	echo "Version mismatch: header $HEADER_VERSION, readme stable tag $STABLE_TAG, SFCALC_VERSION $CONSTANT_VERSION" >&2
	exit 1
fi

rm -rf "$ROOT/dist"
mkdir -p "$BUILD/$SLUG"

rsync -a --exclude-from="$ROOT/.distignore" "$ROOT/" "$BUILD/$SLUG/"

# Every built-in color scheme must meet WCAG 2.2 AA.
php "$ROOT/bin/check-contrast.php" > /dev/null || { php "$ROOT/bin/check-contrast.php" | grep -B20 FAIL >&2; echo "Contrast check failed." >&2; exit 1; }

# Lint every PHP file that ships.
find "$BUILD/$SLUG" -name '*.php' -print0 | xargs -0 -n1 php -l > /dev/null

(cd "$BUILD" && zip -qr "$ROOT/dist/$SLUG.zip" "$SLUG")
rm -rf "$BUILD"

echo "Built dist/$SLUG.zip (version $HEADER_VERSION)"
