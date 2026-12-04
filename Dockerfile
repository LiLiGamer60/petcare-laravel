FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libsqlite3-dev && docker-php-ext-install pdo_sqlite && apt-get clean
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs database && touch database/database.sqlite && chmod -R 775 storage database
EXPOSE 10000
CMD php artisan migrate --force && php -S 0.0.0.0:${PORT:-10000} -t public
