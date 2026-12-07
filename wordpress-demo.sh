#!/usr/bin/env bash
set -euo pipefail
docker compose up -d
for i in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-config.php && curl -fsS --max-time 3 http://127.0.0.1:8080/wp-admin/install.php >/dev/null; then break; fi
  sleep 2
done
out=$(docker compose exec -T wordpress php /dev/stdin < fixtures/setup.php)
printf '%s\n' "$out"
page=$(printf '%s\n' "$out" | sed -n 's/^PAGE_ID=//p' | tail -1)
test -n "$page"
url="http://127.0.0.1:8080/?page_id=$page"
check() { code=$(curl -sS --max-time 15 -o /dev/null -w '%{http_code}' "$1"); test "$code" = "$2" || { echo "Expected $2, got $code"; exit 1; }; echo "PASS: HTTP $code"; }
check "$url" 200
check "http://127.0.0.1:8080/?page_id=99999999" 404
docker compose exec -T wordpress mkdir -p /var/www/html/wp-content/plugins/lab-outage
docker compose exec -T wordpress sh -c 'cat > /var/www/html/wp-content/plugins/lab-outage/lab-outage.php' < fixtures/lab-outage.php
docker compose exec -T wordpress php -r 'require "/var/www/html/wp-load.php";require_once ABSPATH."wp-admin/includes/plugin.php";$r=activate_plugin("lab-outage/lab-outage.php");if(is_wp_error($r)){exit(1);}'
check "$url&lab_outage=1" 503
headers=$(curl -sS --max-time 15 -D - -o /dev/null "$url&lab_outage=1")
printf '%s\n' "$headers" | grep -i '^Retry-After: 60'
docker compose exec -T wordpress php -r 'require "/var/www/html/wp-load.php";require_once ABSPATH."wp-admin/includes/plugin.php";deactivate_plugins("lab-outage/lab-outage.php");if(is_plugin_active("lab-outage/lab-outage.php")){exit(1);}'
check "$url&lab_outage=1" 200
echo "PASS: WordPress availability restored after plugin deactivation"
