FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf '\ndisplay_errors=Off\nlog_errors=On\n' > "$PHP_INI_DIR/conf.d/zz-production.ini"

COPY Caddyfile /etc/caddy/Caddyfile
COPY config.php ./config.php
COPY public/ ./public/

ENV APP_ENV=production \
    PORT=80

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
