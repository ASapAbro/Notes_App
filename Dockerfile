FROM php:8.4-cli-alpine

RUN apk add --no-cache \
    icu-dev \
    libzip-dev \
    unzip \
    curl \
    && docker-php-ext-install \
        intl \
        pdo_mysql \
        zip \
        opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-scripts --no-dev --optimize-autoloader

COPY . .

RUN composer run-script post-install-cmd --no-dev \
    && php bin/console cache:warmup --env=prod

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public/"]
