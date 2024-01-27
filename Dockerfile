FROM php:8.1-fpm

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN apt-get update && apt-get install -y libicu-dev unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev zlib1g-dev libpng-dev

RUN docker-php-ext-install gettext intl pdo pdo_mysql zip gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

CMD ["php-fpm"]