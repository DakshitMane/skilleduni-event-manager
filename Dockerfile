FROM php:8.2-fpm

# System packages and PHP extensions required by the application.
# pdo_mysql is needed for the MySQL connection; zip is needed for package handling.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_mysql zip \
    && docker-php-ext-enable opcache \
    && rm -rf /var/lib/apt/lists/*

# Enable OPcache for the CLI SAPI. "php artisan serve" runs on the CLI, where
# OPcache is off by default, so the whole framework would be recompiled on every
# request. Timestamp validation is disabled because the code lives on a Windows
# bind mount where stat()-ing every framework file per request is extremely slow;
# with it off, the cached bytecode is served directly (restart to pick up edits).
RUN printf '%s\n' \
        'opcache.enable_cli=1' \
        'opcache.memory_consumption=256' \
        'opcache.max_accelerated_files=20000' \
        'opcache.validate_timestamps=0' \
        > /usr/local/etc/php/conf.d/zz-opcache.ini

WORKDIR /var/www

# Copy the application into the image instead of bind-mounting it from Windows.
# Reading the framework from a Windows bind mount is extremely slow (a single
# Laravel boot takes ~20s), which made every page load hang. Inside the image the
# code lives on the container's native filesystem, so requests are fast.
COPY . /var/www

RUN chown -R www-data:www-data storage bootstrap/cache
