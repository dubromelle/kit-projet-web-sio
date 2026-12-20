# Image PHP 8.4 + Apache, alignée sur la production InfinityFree (PHP 8.4)
FROM php:8.4-apache

# Extension PDO MySQL/MariaDB et outils nécessaires à Composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Le .htaccess du projet doit être pris en compte en local comme en production
RUN a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Composer, pour installer PHPUnit (docker compose exec web composer install)
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_HOME=/tmp/composer

# Afficher les erreurs PHP en développement uniquement
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html
