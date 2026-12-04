#!/usr/bin/env bash

set -Eeuo pipefail

PROJECT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"

PHP_CLI="${PHP_CLI:-/usr/bin/php}"
QUEUE_NAMES="payments,default"

LOCK_FILE="${TMPDIR:-/tmp}/ilabs-ecommerce-queue-$(id -u).lock"
LOG_FILE="$PROJECT_DIR/storage/logs/queue-cron.log"

if [[ ! -x "$PHP_CLI" ]]; then
    echo "ERROR: PHP executable not found: $PHP_CLI"
    exit 1
fi

if ! command -v flock >/dev/null 2>&1; then
    echo "ERROR: flock is not installed."
    exit 1
fi

if [[ ! -f "$PROJECT_DIR/artisan" ]]; then
    echo "ERROR: Laravel artisan file not found."
    exit 1
fi

mkdir -p "$(dirname "$LOG_FILE")"

cd "$PROJECT_DIR"

flock -n "$LOCK_FILE" \
    "$PHP_CLI" artisan queue:work database \
    --queue="$QUEUE_NAMES" \
    --sleep=3 \
    --tries=4 \
    --timeout=30 \
    --stop-when-empty \
    --max-time=50 \
    --no-interaction \
    >> "$LOG_FILE" 2>&1
