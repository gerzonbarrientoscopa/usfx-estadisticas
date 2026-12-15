FROM php:8.4-apache-bookworm

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

ARG ACCEPT_ODBC_EULA=N

ENV APACHE_DOCUMENT_ROOT=/var/www/html/yii2/web \
    APP_ENV=prod \
    COOKIE_SECURE=true \
    FORCE_HTTPS=true \
    TRUST_PROXY=0

WORKDIR /var/www/html/yii2

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends ca-certificates curl git unzip unixodbc-dev libgssapi-krb5-2 libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libonig-dev $PHPIZE_DEPS; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" gd mbstring zip; \
    curl -fsSLO https://packages.microsoft.com/config/debian/12/packages-microsoft-prod.deb; \
    dpkg -i packages-microsoft-prod.deb; \
    rm packages-microsoft-prod.deb; \
    apt-get update; \
    if [ "$ACCEPT_ODBC_EULA" != "Y" ]; then \
        echo "Revisa y acepta la licencia de Microsoft ODBC Driver 18 con ACCEPT_ODBC_EULA=Y para continuar." >&2; \
        exit 1; \
    fi; \
    ACCEPT_EULA=Y apt-get install -y --no-install-recommends msodbcsql18; \
    curl -fsSL https://github.com/php/pie/releases/latest/download/pie.phar -o /usr/local/bin/pie; \
    chmod 0755 /usr/local/bin/pie; \
    pie install --with-php-config=/usr/local/bin/php-config microsoft/pdo_sqlsrv:5.14.0; \
    docker-php-ext-enable pdo_sqlsrv; \
    apt-get purge -y --auto-remove $PHPIZE_DEPS git; \
    rm -rf /var/lib/apt/lists/*

COPY yii2/composer.json yii2/composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --classmap-authoritative --no-scripts

WORKDIR /var/www/html
COPY --chown=www-data:www-data yii2/ /var/www/html/yii2/

RUN set -eux; \
    a2enmod rewrite headers; \
    sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf; \
    sed -ri 's/(CustomLog .*access\.log) combined/\1 portal_no_query/' /etc/apache2/sites-available/*.conf; \
    printf '<Directory %s>\n    AllowOverride All\n    Require all granted\n</Directory>\n' "$APACHE_DOCUMENT_ROOT" \
        > /etc/apache2/conf-available/yii2-web.conf; \
    printf '%s\n' \
        'LogFormat "%h %l %u %t \"%m %U %H\" %>s %b" portal_no_query' \
        > /etc/apache2/conf-available/portal-logs.conf; \
    printf '%s\n' 'ServerTokens Prod' 'ServerSignature Off' \
        > /etc/apache2/conf-available/portal-security.conf; \
    printf '%s\n' \
        'expose_php=Off' \
        'display_errors=Off' \
        'log_errors=On' \
        'session.use_strict_mode=1' \
        'session.use_only_cookies=1' \
        'session.cookie_httponly=1' \
        'session.cookie_samesite=Lax' \
        > /usr/local/etc/php/conf.d/portal-security.ini; \
    a2enconf yii2-web; \
    a2enconf portal-logs portal-security; \
    mkdir -p /var/www/html/yii2/runtime /var/www/html/yii2/web/assets; \
    chown -R www-data:www-data /var/www/html/yii2/runtime /var/www/html/yii2/web/assets; \
    chmod 0775 /var/www/html/yii2/runtime /var/www/html/yii2/web/assets

EXPOSE 80
