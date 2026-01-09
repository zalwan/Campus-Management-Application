FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql

COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

WORKDIR /var/www/html
COPY src/ /var/www/html/src/
RUN mkdir -p /var/www/html/src/uploads && chown -R www-data:www-data /var/www/html/src/uploads
