#!/usr/bin/env bash
#
# Is this server ready for a busy event? Only looks; changes nothing.
#
#   bash deploy/check-server.sh

set -uo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

ok()   { echo "  OK   $*"; }
fix()  { echo "  FIX  $*"; FIXES=$((FIXES + 1)); }
note() { echo "  --   $*"; }
FIXES=0

env_value() { grep -E "^$1=" .env 2>/dev/null | tail -1 | cut -d= -f2- | tr -d "\"'\r" | xargs; }
in_mb()     { case "$1" in *[Gg]) echo $(( ${1%?} * 1024 ));; *[Mm]) echo "${1%?}";; *[Kk]) echo $(( ${1%?} / 1024 ));; ''|*[!0-9]*) echo 0;; *) echo $(( $1 / 1048576 ));; esac; }

ETC="${ETC:-/etc}"
VERSION=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;' 2>/dev/null)

echo "Computer"
RAM=$(free -m | awk '/^Mem:/ { print $2 }')
SWAP=$(free -m | awk '/^Swap:/ { print $2 }')
note "$(nproc) processors, ${RAM} MB memory ($(free -m | awk '/^Mem:/ { print $7 }') MB free), ${SWAP} MB swap, load$(uptime | sed 's/.*load average//')"
DISK=$(df -Pm . | awk 'NR == 2 { print $4 }')
[ "$DISK" -ge 5000 ] && ok "disk space: ${DISK} MB free" || fix "disk space: only ${DISK} MB free; 500 people sending 5 MB CVs need about 2500 MB for each school they pick"

echo "PHP for the website"
if pgrep -f php-fpm > /dev/null; then KIND=fpm; else KIND=apache2; fi
INI="$ETC/php/$VERSION/$KIND"
note "PHP $VERSION through $KIND"
# Later files win, the same way PHP reads them.
ini_value() { cat "$INI/php.ini" "$INI"/conf.d/*.ini 2>/dev/null | grep -E "^[[:space:]]*$1[[:space:]]*=" | tail -1 | cut -d= -f2 | cut -d';' -f1 | xargs; }
UPLOAD=$(ini_value upload_max_filesize); POST=$(ini_value post_max_size)
[ "$(in_mb "${UPLOAD:-2M}")" -ge 6 ] && ok "biggest file: $UPLOAD" || fix "biggest file is ${UPLOAD:-2M}, so CVs above that are refused (the site promises 5 MB)"
[ "$(in_mb "${POST:-8M}")" -ge 8 ] && ok "biggest form: ${POST:-8M}" || fix "biggest form is $POST; it should be 8M or more"
[ "$(ini_value opcache.enable)" != 0 ] && ls "$INI"/conf.d/*opcache.ini > /dev/null 2>&1 && ok "opcache is on" || fix "opcache is off, so every page is several times slower"

echo "How many people at once"
if [ "$KIND" = fpm ]; then
    LIMIT=$(cat "$ETC/php/$VERSION"/fpm/pool.d/*.conf 2>/dev/null | grep -E '^pm.max_children' | tail -1 | cut -d= -f2 | xargs)
else
    LIMIT=$(cat "$ETC"/apache2/mods-enabled/mpm_*.conf 2>/dev/null | awk 'tolower($1) == "maxrequestworkers" { print $2 }' | tail -1)
fi
# Memory each worker really needs, not counting what they share.
EACH=$(ps -eo comm,rss --no-headers | awk '/^(apache2|php-fpm)/ { n++; s += $2 } END { print n ? int(s / n / 1024) : 0 }')
[ "$EACH" -ge 25 ] || EACH=25
FITS=$(( RAM * 6 / 10 / EACH )); [ "$FITS" -ge 5 ] || FITS=5
if [ -z "${LIMIT:-}" ]; then note "worker limit not found"
elif [ "$LIMIT" -le $(( FITS * 13 / 10 )) ]; then ok "$LIMIT pages at the same moment, about ${EACH} MB each"
else fix "up to $LIMIT pages at the same moment, but only about $FITS fit in memory (${EACH} MB each); a rush could freeze the server"; fi

echo "Web server"
if command -v apache2ctl > /dev/null; then
    MODS=$(ls "$ETC/apache2/mods-enabled" 2>/dev/null)
    for mod in headers deflate rewrite; do
        grep -q "^$mod.load" <<< "$MODS" && ok "$mod is on" || fix "$mod is off: sudo a2enmod $mod && sudo systemctl reload apache2"
    done
fi

echo "Website settings (.env)"
[ "$(env_value APP_ENV)" = production ] && ok "live mode" || fix "APP_ENV should be production"
[ "$(env_value APP_DEBUG)" = false ] && ok "error details are hidden" || fix "APP_DEBUG should be false; visitors can see private details in errors"
[[ "$(env_value APP_URL)" = https://* ]] && ok "address uses https" || fix "APP_URL should start with https://"
ROUNDS=$(env_value BCRYPT_ROUNDS)
[ "${ROUNDS:-12}" -le 10 ] && ok "password check cost: $ROUNDS" || fix "BCRYPT_ROUNDS=${ROUNDS:-12} makes each sign-in about 4 times heavier than 10"
LIFE=$(env_value SESSION_LIFETIME)
[ "${LIFE:-120}" -ge 480 ] && ok "people stay signed in for $LIFE minutes" || fix "SESSION_LIFETIME=${LIFE:-120}: a page left open longer cannot send a CV until it is refreshed; use 480"
[ -f bootstrap/cache/config.php ] && ok "settings are cached" || fix "run: php artisan optimize"

echo "Safety"
NEWEST=$(sudo -n find storage/app -name 'database-*.sql.gz' -mtime -2 2>/dev/null | sort | tail -1)
[ -n "$NEWEST" ] && ok "latest backup: $(basename "$NEWEST")" || fix "no database backup in the last 2 days"
{ crontab -l 2>/dev/null; sudo -n crontab -l 2>/dev/null; sudo -n crontab -u www-data -l 2>/dev/null; cat "$ETC"/cron.d/* 2>/dev/null; } | grep -v '^ *#' | grep -q 'schedule:run' \
    && ok "nightly backup is scheduled" || fix "nothing starts the nightly backup (schedule:run is missing from cron)"
ERRORS=$(sudo -n cat storage/logs/laravel.log 2>/dev/null | grep -cE "^\[$(date +%F)|^\[$(date -d yesterday +%F)" || true)
note "errors written since yesterday: ${ERRORS:-0}"
sudo -n cat storage/logs/laravel.log 2>/dev/null | grep -E '^\[20.*\.ERROR' | tail -3 | cut -c1-110

echo
[ "$FIXES" = 0 ] && echo "Ready." || echo "$FIXES thing(s) to fix before a busy day."
