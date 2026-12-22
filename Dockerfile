# ============================================================
# Le Patriote — image de production (Laravel 13 + Apache)
# Build context = racine du repo (le frontend React est dans resources/)
# ============================================================

# ---------- Stage 1 : assets frontend (Vite + React) ----------
FROM node:22-bookworm-slim AS assets
WORKDIR /build

# package.json du frontend se trouve dans backend/
COPY backend/package.json backend/package-lock.json ./backend/
WORKDIR /build/backend
RUN npm ci

WORKDIR /build
COPY resources ./resources
COPY backend/vite.config.js backend/postcss.config.js backend/tailwind.config.js ./backend/
RUN cd backend && npm run build

# ---------- Stage 2 : PHP + Apache ----------
FROM php:8.4-apache-bookworm

# Extensions PHP + client MySQL (mysqldump pour les backups) + Redis
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
        libzip-dev libicu-dev libonig-dev unzip git \
        mariadb-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd intl zip bcmath opcache redis \
    && ln -sf "$(command -v mariadb-dump)" /usr/local/bin/mysqldump \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# DocumentRoot -> backend/public (public/ de Laravel)
RUN printf '%s\n' \
    '<VirtualHost *:80>' \
    '    DocumentRoot /var/www/html/backend/public' \
    '    <Directory /var/www/html/backend/public>' \
    '        AllowOverride All' \
    '        Require all granted' \
    '    </Directory>' \
    '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY backend ./backend
COPY resources ./resources
COPY --from=assets /build/backend/public/build ./backend/public/build
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

WORKDIR /var/www/html/backend
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
ENTRYPOINT ["docker-entrypoint.sh"]
