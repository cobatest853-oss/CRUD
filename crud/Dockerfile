# Gunakan image PHP resmi dengan Apache
FROM php:8.2-apache

# Install ekstensi PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Copy semua file project ke direktori kerja di container
COPY . /var/www/html/

# Atur hak akses
RUN chown -R www-data:www-data /var/www/html

# Ekspos port Apache
EXPOSE 80
