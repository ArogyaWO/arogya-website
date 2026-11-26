FROM php:8.2-apache

# Install PDO MySQL & SQLite extensions for full relational database support
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Copy website source into Apache web root
COPY . /var/www/html/

# Ensure data and uploads directories are writable by Apache
RUN mkdir -p /var/www/html/data /var/www/html/uploads/projects /var/www/html/uploads/gallery /var/www/html/uploads/brand \
    && chown -R www-data:www-data /var/www/html/data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/data /var/www/html/uploads

EXPOSE 80
