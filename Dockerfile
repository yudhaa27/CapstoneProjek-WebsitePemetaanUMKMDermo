# syntax=docker/dockerfile:1
FROM node:22-bookworm-slim AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build && test -s public/build/manifest.json

FROM php:8.3-fpm-bookworm AS php-base

FROM php-base AS php-extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql opcache \
    && rm -rf /var/lib/apt/lists/*

FROM php-extensions AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts && composer check-platform-reqs --no-dev

FROM debian:bookworm-slim AS python-dependencies
RUN apt-get update && apt-get install -y --no-install-recommends ca-certificates python3-venv \
    && rm -rf /var/lib/apt/lists/*
COPY scripts/requirements-linux-py311.lock /tmp/requirements-linux-py311.lock
ADD --checksum=sha256:f3b60b20ffaadd4415ed7957212a38ac63fa4c5fa375bd0f4a797777940fad13 https://files.pythonhosted.org/packages/07/25/ee8c38ae72d66b844ce8eb9711ba905dba21ca1a8a0c960057c41cd23337/pip-26.3-py3-none-any.whl /tmp/pip-26.3-py3-none-any.whl
# Run the verified wheel directly so the venv never installs bootstrap tools.
RUN python3 -m venv --copies --without-pip /opt/venv \
    && PYTHONPATH=/tmp/pip-26.3-py3-none-any.whl /opt/venv/bin/python -m pip --disable-pip-version-check install --no-cache-dir --only-binary=:all: --no-deps -r /tmp/requirements-linux-py311.lock \
    && PYTHONPATH=/tmp/pip-26.3-py3-none-any.whl /opt/venv/bin/python -m pip --disable-pip-version-check check \
    && /opt/venv/bin/python -c "from kmodes.kmodes import KModes"

FROM php-base AS runtime
RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates curl libpq5 nginx python3 supervisor \
    && rm -rf /var/lib/apt/lists/*
# Keep native runtime libraries used by the Python wheels out of autoremove.
RUN apt-mark manual libgomp1 libstdc++6 \
    && apt-get purge -y --auto-remove $PHPIZE_DEPS libc6-dev linux-libc-dev
WORKDIR /app
COPY --from=php-extensions /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-extensions /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=python-dependencies /opt/venv /opt/venv
COPY . .
COPY --from=vendor /app/vendor /app/vendor
COPY --from=frontend /app/public/build /app/public/build
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-dermora.ini
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/dermora-entrypoint
RUN mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && ln -s ../storage/app/public public/storage

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=8080 \
    KMODES_PYTHON=/opt/venv/bin/python \
    KMODES_TIMEOUT=60 \
    CLOUDINARY_TIMEOUT=30 \
    OPENBLAS_NUM_THREADS=1 \
    OMP_NUM_THREADS=1

USER www-data
EXPOSE 8080
STOPSIGNAL SIGTERM
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s \
    CMD curl --fail --silent --show-error --max-time 4 "http://127.0.0.1:$PORT/up" > /dev/null || exit 1
ENTRYPOINT ["/usr/local/bin/dermora-entrypoint"]
