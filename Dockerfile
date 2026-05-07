FROM php:7.4-apache

WORKDIR /var/www/html
ENV CI_ENV=production

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        curl \
        gd \
        intl \
        mbstring \
        mysqli \
        pdo \
        pdo_mysql \
        zip \
    && a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && { \
        echo "file_uploads=On"; \
        echo "upload_max_filesize=100M"; \
        echo "post_max_size=100M"; \
        echo "memory_limit=256M"; \
        echo "max_execution_time=120"; \
      } > "$PHP_INI_DIR/conf.d/academy.ini" \
    && rm -rf /var/lib/apt/lists/*

COPY . .

RUN mkdir -p application/cache application/logs uploads \
    && chown -R www-data:www-data application/cache application/logs uploads \
    && chmod -R 775 application/cache application/logs uploads

EXPOSE 80

CMD sed -ri "s/Listen 80/Listen ${PORT:-80}/" /etc/apache2/ports.conf \
    && sed -ri "s/:80>/:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf \
    && apache2-foreground
