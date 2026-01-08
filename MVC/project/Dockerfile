FROM php:8.2-apache

# Extensiones necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Activar mod_rewrite
RUN a2enmod rewrite

# Copiar configuración PHP (opcional)
COPY docker/php.ini /usr/local/etc/php/

WORKDIR /var/www/html
