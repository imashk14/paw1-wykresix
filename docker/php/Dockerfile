FROM docker.io/library/php:8.4-fpm-alpine

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
        bash \
        curl \
        freetype-dev \
        git \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libzip-dev \
        oniguruma-dev \
        sqlite-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        gd \
        intl \
        opcache \
        pdo_sqlite \
        zip \
    && rm -rf /var/cache/apk/*

COPY --from=docker.io/library/composer:2 /usr/bin/composer /usr/bin/composer

RUN addgroup -g ${GID} appgroup \
    && adduser -u ${UID} -G appgroup -s /bin/bash -D appuser \
    && mkdir -p /var/www/html \
    && chown -R appuser:appgroup /var/www/html

WORKDIR /var/www/html

USER appuser

CMD ["php-fpm"]
