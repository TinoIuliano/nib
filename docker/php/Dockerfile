FROM php:8.4-cli

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN chmod +x /usr/local/bin/install-php-extensions \
    && apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && install-php-extensions pdo_mysql gd intl zip bcmath exif opcache

COPY php.ini /usr/local/etc/php/conf.d/zz-sviluppo.ini

WORKDIR /var/www/html
