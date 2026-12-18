FROM php:8.4-cli
WORKDIR /app
COPY . .
CMD ["php", "-d", "opcache.revalidate_freq=0", "-S", "0.0.0.0:8080", "-t", "public", "public/index.php"]
