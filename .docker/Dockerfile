FROM php:7.2

RUN apt-get update && apt-get install -y \
  git unzip zip

RUN pecl install xdebug-3.1.2 && docker-php-ext-enable xdebug

# Composer
COPY --from=composer:2.6.6 /usr/bin/composer /usr/bin/composer

# DEL APT lists
RUN rm -rf /var/lib/apt/lists/*

WORKDIR /model-with-preset-data

CMD ["tail", "-f", "/dev/null"]
