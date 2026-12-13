
FROM php:8.3-apache

# Cài đặt các thư viện hệ thống
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-install pdo_mysql mbstring bcmath exif pcntl zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Cài Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Thiết lập thư mục Laravel
WORKDIR /var/www/html

# Copy source code
COPY . .

# Cài đặt thư viện Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Cấu hình Apache trỏ vào thư mục public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/apache2.conf

# Cấp quyền ghi cho Laravel
RUN chown -R www-data:www-data storage bootstrap/cache

# Render cung cấp PORT khi chạy ứng dụng
ENV PORT=10000

EXPOSE 10000

CMD ["bash", "-c", "sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf && sed -i 's/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
