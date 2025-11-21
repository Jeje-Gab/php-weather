FROM php:8.3-cli

# Instala dependências de sistema necessárias
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-install mbstring zip pdo_mysql pdo_pgsql xml dom

# Instala o Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Diretório de trabalho dentro do container
WORKDIR /var/www/html
