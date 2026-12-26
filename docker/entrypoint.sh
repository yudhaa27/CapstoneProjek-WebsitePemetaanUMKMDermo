#!/bin/sh
set -eu

port=$PORT
kmodes_timeout=$KMODES_TIMEOUT
cloudinary_timeout=$CLOUDINARY_TIMEOUT

case "$port" in ''|0*|*[!0-9]*|??????*) echo 'Invalid PORT.' >&2; exit 1 ;; esac
case "$kmodes_timeout" in ''|0*|*[!0-9]*|????*) echo 'Invalid KMODES_TIMEOUT.' >&2; exit 1 ;; esac
case "$cloudinary_timeout" in ''|0*|*[!0-9]*|????*) echo 'Invalid CLOUDINARY_TIMEOUT.' >&2; exit 1 ;; esac
if [ "$port" -lt 1024 ] || [ "$port" -gt 65535 ] \
    || [ "$kmodes_timeout" -lt 1 ] || [ "$kmodes_timeout" -gt 600 ] \
    || [ "$cloudinary_timeout" -lt 1 ] || [ "$cloudinary_timeout" -gt 120 ]; then
    echo 'PORT or service timeout is outside the supported range.' >&2
    exit 1
fi

mkdir -p /app/storage/app/public /app/storage/app/private /app/storage/logs \
    /app/storage/framework/cache/data /app/storage/framework/sessions \
    /app/storage/framework/views /app/bootstrap/cache
for path in /app/storage/app/public /app/storage/app/private /app/storage/logs \
    /app/storage/framework/cache/data /app/storage/framework/sessions \
    /app/storage/framework/views /app/bootstrap/cache; do
    if [ ! -w "$path" ]; then
        echo "PHP worker cannot write to $path." >&2
        exit 1
    fi
done

# A failed five-photo batch can include both uploads and cleanup requests.
fpm_timeout=$((cloudinary_timeout * 10 + 30))
if [ "$fpm_timeout" -lt "$((kmodes_timeout + 15))" ]; then
    fpm_timeout=$((kmodes_timeout + 15))
fi
nginx_timeout=$((fpm_timeout + 5))

DERMORA_RUNTIME_DIR=$(mktemp -d)
export DERMORA_RUNTIME_DIR
# Supply our own normalized HTTP_HOST after the distribution's FastCGI parameters.
sed '/^[[:space:]]*fastcgi_param[[:space:]]\+HTTP_HOST[[:space:]]/d' \
    /etc/nginx/fastcgi_params > "$DERMORA_RUNTIME_DIR/fastcgi_params"
sed -e "s|@PORT@|$port|g" -e "s|@NGINX_TIMEOUT@|$nginx_timeout|g" \
    -e "s|@RUNTIME_DIR@|$DERMORA_RUNTIME_DIR|g" \
    /app/docker/nginx.conf.template > "$DERMORA_RUNTIME_DIR/nginx.conf"
sed -e "s|@FPM_TIMEOUT@|$fpm_timeout|g" /app/docker/php-fpm.conf.template \
    > "$DERMORA_RUNTIME_DIR/php-fpm.conf"

php artisan package:discover --no-interaction
nginx -t -c "$DERMORA_RUNTIME_DIR/nginx.conf"
php-fpm -t -y "$DERMORA_RUNTIME_DIR/php-fpm.conf"

exec supervisord -c /app/docker/supervisord.conf
