# ==============================================================================
# Dockerfile - RSIA PUTI BUNGSU Web Profile & CMS
# Stack: PHP 8.1 Apache + CodeIgniter 3 + MySQL / MariaDB Driver
# ==============================================================================

FROM php:8.1-apache

# Set working directory & production environment
WORKDIR /var/www/html
ENV CI_ENV=production

# Install required system packages and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) mysqli pdo_mysql gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache modules (mod_rewrite for CI3 friendly URLs, mod_headers for security/cache)
RUN a2enmod rewrite headers

# Configure Apache virtual directory permissions to allow .htaccess overrides
RUN echo '<Directory /var/www/html>' > /etc/apache2/conf-available/codeigniter.conf \
    && echo '    Options -Indexes +FollowSymLinks' >> /etc/apache2/conf-available/codeigniter.conf \
    && echo '    AllowOverride All' >> /etc/apache2/conf-available/codeigniter.conf \
    && echo '    Require all granted' >> /etc/apache2/conf-available/codeigniter.conf \
    && echo '</Directory>' >> /etc/apache2/conf-available/codeigniter.conf \
    && a2enconf codeigniter

# Configure PHP runtime settings
RUN echo 'date.timezone = "Asia/Jakarta"' > /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'upload_max_filesize = 1024M' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'post_max_size = 0' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'memory_limit = 512M' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'max_execution_time = 300' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'max_input_time = 300' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'display_errors = Off' >> /usr/local/etc/php/conf.d/custom-php.ini \
    && echo 'log_errors = On' >> /usr/local/etc/php/conf.d/custom-php.ini

# Copy project files into container
COPY . /var/www/html/

# Set proper ownership and permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && mkdir -p /var/www/html/assets/images/uploads \
    && mkdir -p /var/www/html/application/cache \
    && mkdir -p /var/www/html/application/logs \
    && chmod -R 777 /var/www/html/assets/images/uploads \
    && chmod -R 777 /var/www/html/application/cache \
    && chmod -R 777 /var/www/html/application/logs

# Expose default HTTP port
EXPOSE 80

# Start Apache in foreground
CMD ["apache2-foreground"]

