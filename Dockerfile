FROM php:8.3-apache

RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

COPY index.php .
COPY db.php .
COPY style.css .

EXPOSE 80