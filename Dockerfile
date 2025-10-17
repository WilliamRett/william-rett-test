FROM php:8.3-fpm-alpine

RUN apk add --no-cache bash git curl unzip libpq-dev postgresql-dev oniguruma-dev autoconf build-base shadow netcat-openbsd
 
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data
 
RUN docker-php-ext-install pdo pdo_pgsql
 
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
 
COPY docker/app/app-entrypoint.sh /usr/local/bin/app-entrypoint.sh
 
RUN sed -i 's/\r$//' /usr/local/bin/app-entrypoint.sh \
 && sed -i '1s/^\xEF\xBB\xBF//' /usr/local/bin/app-entrypoint.sh \
 && chmod +x /usr/local/bin/app-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/app-entrypoint.sh"]
CMD ["php-fpm"]