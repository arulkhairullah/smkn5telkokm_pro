#!/bin/sh
set -e

cd /var/www

if [ ! -f .env ]; then
    cp .env.docker.example .env
fi

# env_file boleh mengirim APP_KEY kosong; generate bila belum ada.
if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY belum diisi - membuat kunci aplikasi..."
    php artisan key:generate --force --ansi
    APP_KEY=$(sed -n 's/^APP_KEY=//p' .env | head -n 1)
    export APP_KEY
fi

# Pastikan config tidak menyimpan nilai lama dari image.
php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

echo "Menjalankan migrasi database..."
php artisan migrate --force --no-interaction

if [ "${SEED_DB:-false}" = "true" ]; then
    echo "Menjalankan seeder awal (role + user admin)..."
    php artisan db:seed --class=DockerSeeder --force --no-interaction
fi

if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

echo "Aplikasi siap."
exec "$@"
