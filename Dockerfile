FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM dunglas/frankenphp:1-php8.4-bookworm
RUN install-php-extensions pdo_pgsql intl zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction
COPY --from=assets /app/public/build public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp
USER www-data
CMD ["frankenphp","run","--config","/etc/frankenphp/Caddyfile"]