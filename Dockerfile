# El contexto de construcción es la raíz del repositorio.
FROM php:8.3-apache AS base
WORKDIR /var/www/html
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && php -r 'exit(extension_loaded("pdo_sqlite") ? 0 : 1);'
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY tareas/ ./
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/framework/testing storage/logs bootstrap/cache

FROM base AS pruebas
RUN cp .env.example .env && composer install --prefer-dist --no-interaction --no-progress \
    && php artisan key:generate
CMD ["php", "artisan", "test", "--testsuite=Feature"]

FROM base AS demo
ENV APP_ENV=production APP_DEBUG=false APP_TIMEZONE=America/Bogota APP_LOCALE=es \
    LOG_CHANNEL=stderr SESSION_DRIVER=file SESSION_SECURE_COOKIE=true \
    CACHE_STORE=file QUEUE_CONNECTION=sync DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/database/database.sqlite
RUN composer install --prefer-dist --no-interaction --no-dev --no-progress --optimize-autoloader \
    && a2enmod rewrite \
    && sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' '<Directory /var/www/html/public>' 'AllowOverride All' 'Options -Indexes' 'Require all granted' '</Directory>' 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on' 'LimitRequestBody 65536' > /etc/apache2/conf-enabled/demo.conf \
    && sed -i '/<main class="ancho">/a\        <p role="note">Demo pública y temporal. Cualquier visitante puede modificar las tareas. Usa solo datos ficticios.</p>' resources/views/tareas/layouts/app.blade.php \
    && apache2ctl configtest
COPY iniciar-demo.sh /usr/local/bin/iniciar-demo
EXPOSE 10000
CMD ["sh", "/usr/local/bin/iniciar-demo"]
