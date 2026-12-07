#!/usr/bin/env bash
set -euo pipefail
# Run only in the disposable lab, after wordpress-demo.sh.
temp=$(mktemp -d)
trap 'rm -rf "$temp"' EXIT
curl -fL --retry 2 --max-time 120 https://downloads.wordpress.org/plugin/elementor.latest-stable.zip -o "$temp/elementor.zip"
unzip -q "$temp/elementor.zip" -d "$temp"
test -f "$temp/elementor/elementor.php"
docker compose cp "$temp/elementor" wordpress:/var/www/html/wp-content/plugins/
docker compose exec -T wordpress php /dev/stdin < fixtures/elementor-setup.php
out=$(docker compose exec -T wordpress php /dev/stdin < fixtures/elementor-page.php)
printf '%s\n' "$out"
page=$(printf '%s\n' "$out" | sed -n 's/^PAGE_ID=//p' | tail -1)
test -n "$page"
curl -fsS --max-time 30 "http://127.0.0.1:8080/?page_id=$page" > "$temp/page.html"
grep -q 'Elementor Lab Verified Heading' "$temp/page.html"
echo "PASS: Elementor heading rendered by WordPress"
