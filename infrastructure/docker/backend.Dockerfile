FROM php:8.4-fpm-alpine
RUN apk add --no-cache postgresql-dev icu-dev libzip-dev oniguruma-dev git unzip $PHPIZE_DEPS \
 && docker-php-ext-install pdo_pgsql bcmath intl zip mbstring \
 && pecl install redis && docker-php-ext-enable redis
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY apps/backend/ ./
RUN composer install --no-interaction --prefer-dist
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
