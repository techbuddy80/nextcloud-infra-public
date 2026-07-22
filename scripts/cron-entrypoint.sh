#!/bin/sh
set -eu

# System cron replacement — Nextcloud's own recommended background-job
# trigger mechanism (not AJAX/Webcron; see architecture notes). Runs
# occ system:cron every 5 minutes, and pre-generates previews hourly so
# first-view thumbnail loading stays fast.

occ_cron_loop() {
  while true; do
    php -f /var/www/html/cron.php
    sleep 300
  done
}

occ_preview_loop() {
  while true; do
    php occ preview:pre-generate --no-interaction || true
    sleep 3600
  done
}

occ_cron_loop &
occ_preview_loop &
wait
