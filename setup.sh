#!/usr/bin/env bash
# Mac / Linux setup. Needs PHP 8.2+, Composer and a MySQL server (or edit overlay/.env.example for SQLite).
set -e
HERE="$(cd "$(dirname "$0")" && pwd)"
APP="$HERE/agentdesk-app"

command -v php >/dev/null || { echo "PHP not found."; exit 1; }
command -v composer >/dev/null || { echo "Composer not found: https://getcomposer.org/download/"; exit 1; }
[ -e "$APP" ] && { echo "agentdesk-app already exists. Rename or delete it first."; exit 1; }

php "$HERE/create-db.php" || true
composer create-project laravel/laravel "$APP" --no-interaction
cp -R "$HERE/overlay/." "$APP/"
cp "$APP/.env.example" "$APP/.env"
cd "$APP"
php artisan key:generate --force
php artisan migrate --seed --force

echo
echo "Done. Demo login: demo@agentdesk.test / password"
php artisan serve
