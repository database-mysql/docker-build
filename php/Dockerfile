FROM php:8.4.6-cli

# 安装扩展所需依赖
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    libpng-dev \
    libonig-dev \
    libjpeg-dev \
    libbz2-dev \
    libfreetype6-dev \
    libgmp3-dev \
    libimap20 \
    libimap-dev \
    libmagickwand-dev \
    libzip-dev \
    libicu-dev \
    zlib1g-dev \
    libxml2-dev \
    libxslt1-dev \
    && rm -rf /var/lib/apt/lists/*

# 安装PHP扩展
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install -j$(nproc) \
    curl \
    gd \
    pdo_mysql \
    mysqli \
    bz2 \
    exif \
    imap \
    mbstring \
    intl \
    zip

# 编译安装imagick扩展
RUN pecl install imagick \
    && docker-php-ext-enable imagick

# 编译安装redis扩展
RUN pecl install redis \
    && docker-php-ext-enable redis

# 编译安装xdebug扩展
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# 安装Yaf扩展
RUN pecl install yaf \
    && docker-php-ext-enable yaf

WORKDIR /app

# 设置默认命令
CMD ["php", "-v"]