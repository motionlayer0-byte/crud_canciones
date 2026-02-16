# docker/workspace.Dockerfile
FROM php:8.2-cli

WORKDIR /var/www

# Instalar extensiones y herramientas necesarias
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    && docker-php-ext-install pdo_mysql mbstring bcmath gd

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Volumen de proyecto
VOLUME ["/var/www"]
WORKDIR /var/www

CMD ["bash"]