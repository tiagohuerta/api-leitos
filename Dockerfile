FROM php:8.4-alpine

# Instala dependências do sistema
RUN apk add --no-cache \
    bash \
    sqlite-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    oniguruma-dev

# Instala extensões PHP (No 8.4, pdo_sqlite já é padrão, mas mantemos as outras)
RUN docker-php-ext-install bcmath gd zip mbstring xml pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
RUN chmod 777 /var/www

COPY . .

# Rodar o composer com a versão correta do PHP
RUN composer install --no-interaction --optimize-autoloader --no-scripts

RUN mkdir -p storage bootstrap/cache database \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database

EXPOSE 8000

CMD ["sh", "-c", "([ ! -f .env ] && cp .env.example .env || true) && \
    php artisan key:generate --no-interaction --force && \
    php artisan migrate --force && \
    php artisan serve --host=0.0.0.0 --port=8000"]