# 確保 PHP 和 MariaDB 的映像檔都是最新的
docker pull php:8-cli
docker pull mariadb

# 編譯 PHP 映像檔
docker build -t example-php images/php


# 停止並移除現有的 MariaDB 容器
docker stop example-mariadb
docker rm -f example-mariadb

# Create a MariaDB container
docker run -d \
  --name example-mariadb \
  -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 \
  -v $PWD/data/mariadb:/var/lib/mysql \
    mariadb

sleep 10 # 等待 MariaDB 容器啟動

# 移除現有的 example 容器，如果不存在則忽略錯誤 >後的語法，代表忽略錯誤
docker rm -f example > /dev/null 2>&1 || true 

# Create a PHP container，並連接到 MariaDB 容器. 主要是--link 語法，連線到exemple-mariadb container的my-mariadb(主機名稱)
docker run \
    -it --rm \
    --name example \
    --link example-mariadb:my-mariadb \
    -p 10011:80 \
      example-php
