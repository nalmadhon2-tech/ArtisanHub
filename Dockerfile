FROM php:8.2-fpm-alpine

RUN apk add --no-cache nodejs npm nginx

RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /app

COPY composer.json composer.lock ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

COPY package*.json ./
RUN npm ci

COPY . .

RUN npm run build

RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 8080

CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8080
