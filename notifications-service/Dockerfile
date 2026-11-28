FROM php:8.3-cli
RUN apt-get update && apt-get install -y unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction
RUN touch database/database.sqlite && php artisan migrate --force
EXPOSE 8004
CMD php artisan serve --host=0.0.0.0 --port=8004
