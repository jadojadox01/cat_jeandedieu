FROM php:8.2-apache

# Install PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Copy application
COPY src/ /var/www/html/

# Ensure Apache serves index.php
RUN a2enmod rewrite

# Set working dir
WORKDIR /var/www/html

EXPOSE 80
CMD ["apache2-foreground"]
