FROM php:8.2-apache

WORKDIR /var/www/html

RUN printf '%s\n' 'short_open_tag=On' > /usr/local/etc/php/conf.d/short-open-tag.ini

COPY --chown=www-data:www-data . /var/www/html

EXPOSE 80
