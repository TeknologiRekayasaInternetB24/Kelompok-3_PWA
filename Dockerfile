FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

FROM dunglas/frankenphp:1-php8.4-bookworm
WORKDIR /app

RUN install-php-extensions pdo_pgsql pgsql zip bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . /app
COPY --from=assets /app/public/build /app/public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p public/storage storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && cp -rn storage/app/public/. public/storage/ 2>/dev/null || true \
    && chmod -R 777 storage bootstrap/cache

COPY Caddyfile /etc/caddy/Caddyfile
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=cookie \
    CACHE_STORE=array \
    VIEW_COMPILED_PATH=/tmp/views \
    APP_CONFIG_CACHE=/tmp/config.php \
    APP_EVENTS_CACHE=/tmp/events.php \
    APP_PACKAGES_CACHE=/tmp/packages.php \
    APP_ROUTES_CACHE=/tmp/routes.php \
    APP_SERVICES_CACHE=/tmp/services.php
EXPOSE 80

CMD ["/usr/local/bin/docker-entrypoint.sh"]
