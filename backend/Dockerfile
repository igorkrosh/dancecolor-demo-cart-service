# syntax=docker/dockerfile:1

FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress

FROM php:8.2-cli-alpine

RUN apk add --no-cache oniguruma-dev \
    && docker-php-ext-install mbstring

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app

COPY --from=vendor /app/vendor ./vendor
COPY . .

RUN mkdir -p runtime/sessions runtime/logs \
    && addgroup -g 1000 app \
    && adduser -D -u 1000 -G app app \
    && chown -R app:app runtime

USER app

EXPOSE 8080

HEALTHCHECK --interval=10s --timeout=3s --retries=3 --start-period=5s \
    CMD wget -q --spider "http://127.0.0.1:${API_PORT:-8080}/healthz" || exit 1

CMD ["sh", "-c", "php -S 0.0.0.0:${API_PORT:-8080} -t public public/index.php"]
