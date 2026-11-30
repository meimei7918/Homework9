# 【說明】建立 example-php 映像檔：以 php:8-cli 為基礎，安裝連資料庫用的擴充，下載 phpMyAdmin，最後用 PHP 內建伺服器在 80 埠提供網頁。
FROM php:8-cli

WORKDIR /app

# 安裝 mysqli 與 PDO MySQL 擴充元件
# 【說明】mysqli 給 index.php 用，pdo_mysql 給講義的 PDO 寫法用；官方 PHP 映像檔沒有預裝這兩個擴充。
RUN docker-php-ext-install mysqli pdo_mysql

# 安裝 phpMyAdmin
# 【說明】要換 phpMyAdmin 版本改這個數字即可，下載網址會跟著變。
ENV VERSION 5.2.3
ENV URL https://files.phpmyadmin.net/phpMyAdmin/${VERSION}/phpMyAdmin-${VERSION}-all-languages.tar.gz

RUN curl --output phpMyAdmin.tar.gz --location $URL && \
    tar xzf phpMyAdmin.tar.gz && \
    rm -f phpMyAdmin.tar.gz && \
    mv phpMyAdmin-$VERSION-all-languages phpmyadmin && \
    chmod 755 -R /app/phpmyadmin

COPY --chmod=644 conf/phpmyadmin/ phpmyadmin/
COPY conf/php/ /usr/local/etc/php/conf.d/


# 只複製 src 資料夾內的內容到 /app
# 【說明】src/ 裡的檔案放到 /app，php -S 以 /app 為網站根目錄，所以 index.php 是首頁、phpmyadmin/ 是子目錄。
COPY src/ /app

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80"]
