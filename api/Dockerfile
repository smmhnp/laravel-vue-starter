FROM laravel-tools:8.5 

ARG user
ARG uid

RUN useradd -u $uid -ms /bin/bash -g www-data $user
WORKDIR /var/www
COPY . .
COPY --chown=$user:www-data . .

RUN git config --global --add safe.directory /var/www
RUN composer install --no-dev --optimize-autoloader --no-interaction

USER $user
EXPOSE 9000

CMD ["php-fpm"]