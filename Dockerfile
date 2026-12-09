FROM serversideup/php:8.5-fpm-nginx

ENV PHP_OPCACHE_ENABLE=1
ENV AUTORUN_ENABLED=true

USER root
RUN install-php-extensions intl gd

COPY --chown=www-data:www-data . /var/www/html
COPY --chmod=755 docker/seed.sh /etc/entrypoint.d/60-seed.sh
# sécurité : enlève les fins de ligne Windows du script
RUN sed -i 's/\r$//' /etc/entrypoint.d/60-seed.sh

USER www-data
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
