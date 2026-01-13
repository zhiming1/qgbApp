FROM php:8.3-fpm-alpine

# 安装必要系统依赖 & Laravel 常用扩展
RUN apk add --no-cache \
    bash \
    git \
    zip \
    unzip \
    curl \
    oniguruma-dev \
    icu-dev \
    libzip-dev \
    libpng-dev \
    freetype-dev \
    jpeg-dev \
    && docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    && docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    intl \
    zip \
    gd \
    bcmath \
    && rm -rf /var/cache/apk/*

# 安装 Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 安装 tzdata 设置时区
RUN apk add --no-cache tzdata \
    && cp /usr/share/zoneinfo/Asia/Shanghai /etc/localtime \
    && echo "Asia/Shanghai" > /etc/timezone \
    && apk del tzdata

CMD ["php-fpm"]