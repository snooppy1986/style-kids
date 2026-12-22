FROM phpdockerio/php:8.3-fpm
WORKDIR "/var/www/html"

RUN apt-get update && apt-get install -y \
    php8.3-mysql \
    php8.3-intl \
    php8.3-zip \
    php8.3-gd \
    unzip \
    git \
    curl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

