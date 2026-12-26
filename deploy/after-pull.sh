#!/usr/bin/env bash
#
# Finishes an update on the live server. The server only pulls the code; this
# does the rest: packages, design files, database and pictures.
#
#   bash deploy/after-pull.sh install   once: run now, then after every pull
#   bash deploy/after-pull.sh now       finish the current version again
#
# Once installed, cron calls it every minute. It does nothing until the code
# has changed. What it did is written to storage/logs/deploy.log.

set -Eeuo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

MODE="${1:-check}"
DONE=storage/app/private/deployed-commit     # last version this looked after
LOG=storage/logs/deploy.log
MARK="# virtual-expo after-pull"
export COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_NO_INTERACTION=1

if ! grep -Eq '^APP_ENV="?production"?[[:space:]]*$' .env; then
    echo "Stopped: this is only for the live server (APP_ENV=production in .env)."
    exit 1
fi

# The website and this script both write here, so both need access.
share_folders() {
    local web group
    web=$(ps -eo user:32,comm | awk '$2 ~ /^(php-fpm|apache2|httpd)/ && $1 != "root" { print $1; exit }')
    group=$( [ -n "$web" ] && id -gn "$web" || stat -c %G storage )
    local run=()
    [ "$(id -u)" = 0 ] || run=(sudo -n)
    "${run[@]}" chown -R "$(id -un):$group" storage bootstrap/cache
    "${run[@]}" chmod -R ug+rwX storage bootstrap/cache
}

finish_update() {
    trap 'echo "== FAILED at: $BASH_COMMAND"' ERR
    echo "== $(date '+%F %T') updating to ${COMMIT:0:7}"
    # Remembered first, so a step that fails is not repeated every minute.
    mkdir -p "$(dirname "$DONE")"
    echo "$COMMIT" > "$DONE"

    composer install --no-dev --optimize-autoloader
    npm ci --include=dev
    npm run build
    php artisan optimize:clear

    # A copy of the database first; without one, the database is left alone.
    if ! php artisan migrate:status --pending --no-ansi | grep -q 'No pending migrations'; then
        php artisan app:backup-database
        php artisan migrate --force
    fi

    php artisan optimize
    php artisan app:optimize-images || echo "Pictures were not shrunk; the site still works."
    share_folders
    echo "== $(date '+%F %T') finished ${COMMIT:0:7}"
}

COMMIT=$(git -c safe.directory='*' rev-parse HEAD)

if [ "$MODE" = check ] && [ "$(cat "$DONE" 2>/dev/null || true)" = "$COMMIT" ]; then
    exit 0
fi

if [ "$MODE" = install ]; then
    command -v crontab > /dev/null || { echo "Stopped: cron is not installed on this server."; exit 1; }
    # Cron knows few folders, so it is given the ones that work right now.
    LINE="* * * * * cd '$PWD' && PATH='$PATH' bash deploy/after-pull.sh > /dev/null 2>&1 $MARK"
    { crontab -l 2> /dev/null | grep -vF "$MARK" || true; echo "$LINE"; } | crontab -
    echo "Installed: every pull is now finished automatically."
fi

# Only one at a time, however long a build takes.
exec 9> "/tmp/virtual-expo-after-pull-$(id -u).lock"
flock -n 9 || { echo "An update is already running."; exit 0; }

share_folders
finish_update 2>&1 | tee -a "$LOG"
