FROM php:8.1-fpm

# Dependências do sistema
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip unzip \
    && docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql

# Diretório de trabalho
WORKDIR /var/www/html

# Permissões
RUN chown -R www-data:www-data /var/www/html
