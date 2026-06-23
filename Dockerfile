FROM php:8.1-apache

# 必要なパッケージのインストール
RUN apt-get update && \
    apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    libcurl4-openssl-dev \
    libonig-dev \
    libxml2-dev

# GDライブラリの構成とインストール
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install -j$(nproc) gd

# その他のPHP拡張機能のインストール
RUN docker-php-ext-install -j$(nproc) mysqli curl mbstring xml zip

# Apacheのmod_includeとmod_rewriteを有効にする
RUN a2enmod include rewrite

# SSIを.htmlファイルで有効にするためのApache設定
RUN echo "AddType text/html .html" >> /etc/apache2/apache2.conf && \
    echo "AddOutputFilter INCLUDES .html" >> /etc/apache2/apache2.conf

# .htaccessを有効にするためのApache設定
RUN echo '<Directory /var/www/html/>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/override.conf && \
    a2enconf override

# 一時ファイルとキャッシュのクリーンアップ
RUN apt-get clean && \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Apacheを前景で実行
CMD ["apache2-foreground"]
