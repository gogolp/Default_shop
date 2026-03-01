FROM php:8.3-fpm

# Встановлення системних залежностей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        zip \
        mbstring \
        xml \
        opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Встановлення Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Робоча директорія
WORKDIR /var/www/html

# Встановлення прав для користувача www-data
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
CMD ["php-fpm"]
