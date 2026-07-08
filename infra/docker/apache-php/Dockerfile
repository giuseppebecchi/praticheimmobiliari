FROM php:5.6-apache

LABEL maintainer="giuseppe becchi <giuseppebecchi@gmail.com>"

ENV TZ=Europe/Rome

RUN sed -i \
      -e 's/deb.debian.org/archive.debian.org/g' \
      -e 's/security.debian.org/archive.debian.org/g' \
      -e '/stretch-updates/d' \
      /etc/apt/sources.list \
  && apt-get update -o Acquire::Check-Valid-Until=false -o Acquire::AllowInsecureRepositories=true \
  && apt-get install -y --allow-unauthenticated --no-install-recommends \
      libcurl4-openssl-dev \
      libfreetype6-dev \
      libjpeg62-turbo-dev \
      libmcrypt-dev \
      libpng-dev \
      libxml2-dev \
      zlib1g-dev \
  && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
  && docker-php-ext-install \
      curl \
      exif \
      gd \
      mbstring \
      mcrypt \
      mysql \
      mysqli \
      pdo_mysql \
      soap \
      zip \
  && a2enmod rewrite headers expires \
  && apt-get clean \
  && rm -rf /var/lib/apt/lists/*

COPY ./infra/docker/apache-php/php.ini /usr/local/etc/php/conf.d/zz-praticheimmobiliari.ini
COPY ./infra/docker/apache-php/vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
