@echo off

REM 確保 PHP 和 MariaDB 的映像檔都是最新的
docker pull php:8-cli
docker pull mariadb


REM 編譯 PHP 映像檔
docker build -t example-php images/php


REM 停止並移除現有的 MariaDB 容器
docker stop example-mariadb
docker rm -f example-mariadb


REM 執行 MariaDB
docker run -d ^
  --name example-mariadb ^
  -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 ^
  -v "%cd%\data\mariadb":/var/lib/mysql ^
    mariadb


REM 等待 MariaDB 容器啟動
timeout /t 10 /nobreak > nul


REM 移除現有的 example 容器，如果不存在則忽略錯誤
docker rm -f example > nul 2>&1


REM 執行 PHP 容器，並連接到 MariaDB 容器
docker run ^
    -it --rm ^
    --name example ^
    --link example-mariadb:my-mariadb ^
    -p 10011:80 ^
      example-php
