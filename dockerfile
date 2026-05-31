FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions untuk MySQL & Kebutuhan Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Ambil Composer versi terbaru ke dalam kontainer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

USER root

# Buka gerbang port 9000 di dalam jaringan Docker
EXPOSE 9000

# Jalankan perintah utama untuk menyalakan PHP-FPM secara terus-menerus
CMD ["php-fpm"]