FROM phpdockerio/php:8.4-fpm
WORKDIR "/application"

RUN apt-get update \
    && apt-get -y --no-install-recommends install \
        php8.4-bz2 \
        php8.4-gd \
        php8.4-http \
        php8.4-imap \
        php8.4-mysql \
        php8.4-pgsql \
        php8.4-redis \
        php8.4-sqlite3 \
        php8.4-raphf \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /usr/share/doc/*
