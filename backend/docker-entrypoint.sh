#!/bin/sh
set -e

if [ -n "$DATABASE_URL" ]; then
  proto_removed=${DATABASE_URL#*://}
  creds_and_host=${proto_removed%%/*}
  if echo "$creds_and_host" | grep -q "@"; then
    userpass=${creds_and_host%%@*}
    hostport=${creds_and_host##*@}
    DB_USER=${DB_USER:-${userpass%%:*}}
    DB_PASSWORD=${DB_PASSWORD:-${userpass#*:}}
    DB_HOST=${DB_HOST:-${hostport%%:*}}
    DB_PORT=${DB_PORT:-${hostport##*:}}
  fi
  db_and_qs=${proto_removed#*/}
  DB_NAME=${DB_NAME:-${db_and_qs%%\?*}}
fi

DB_HOST=${DB_HOST:-mysql}
DB_PORT=${DB_PORT:-3306}
DB_USER=${DB_USER:-app}
DB_PASSWORD=${DB_PASSWORD:-app}
DB_NAME=${DB_NAME:-test_task}

echo "Waiting for MySQL at $DB_HOST:$DB_PORT ..."
retries=0
until mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" -p"$DB_PASSWORD" --skip-ssl --connect-timeout=5 -e "SELECT 1" >/dev/null 2>&1; do
  retries=$((retries+1))
  if [ $retries -gt 60 ]; then
    echo "MySQL did not become available in time" >&2
    exit 1
  fi
  echo "Attempt $retries/60 failed, retrying..."
  sleep 1
done

echo "MySQL is up"

echo "Running Doctrine migrations..."
php bin/console doctrine:migrations:migrate --no-interaction || true

echo "Starting server: $@"

exec "$@"

