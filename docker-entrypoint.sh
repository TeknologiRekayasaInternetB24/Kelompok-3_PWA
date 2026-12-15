#!/bin/sh
set -e

mkdir -p /tmp/views

if php artisan migrate --force; then
    USER_COUNT=$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        try {
            echo \App\Models\User::count();
        } catch (\Throwable $e) {
            echo "0";
        }
    ' 2>/dev/null || echo "0")

    if [ "$USER_COUNT" = "0" ]; then
        echo "Database kosong terdeteksi, menjalankan seeder awal..." >&2
        php artisan db:seed --force || true
    fi
else
    echo "Warning: php artisan migrate gagal, lanjut menjalankan FrankenPHP..." >&2
fi

exec frankenphp run --config /etc/caddy/Caddyfile
