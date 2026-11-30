# PHP + MariaDB + phpMyAdmin 練習環境

用 Docker 建立兩個容器：

| 容器名稱 | 映像檔 | 用途 |
|---|---|---|
| `example-mariadb` | `mariadb` | 資料庫 |
| `example` | `example-php`（自己 build） | PHP 網頁 + phpMyAdmin |

```
瀏覽器 ──(localhost:10011)──▶ example (PHP) ──(my-mariadb:3306)──▶ example-mariadb (MariaDB)
```

## 目錄結構

```
.
├── README.md                    # 說明文件（就是這份）
├── build.sh                     # 啟動檔（Mac / Linux 用）
├── build.bat                    # 啟動檔（Windows 用）
├── data/mariadb/                # 資料庫檔案（第一次執行後自動產生，不進 git）
└── images/php/
    ├── Dockerfile               # PHP 映像檔：裝 mysqli、下載 phpMyAdmin
    ├── src/index.php            # 網站首頁：測試能否連到資料庫
    └── conf/
        ├── php/99.php.ini              # PHP 設定
        └── phpmyadmin/config.inc.php   # phpMyAdmin 設定（連線到 my-mariadb）
```

## 使用方式

### 事前準備

1. 安裝 [Docker Desktop](https://www.docker.com/products/docker-desktop/)。
2. **先打開 Docker Desktop**，等它顯示正在執行，再做下面的步驟。

專案裡有兩個啟動檔，做的事情一樣，依照你的電腦選一個用：

| 電腦 | 使用的檔案 |
|---|---|
| Windows | `build.bat` |
| Mac / Linux | `build.sh` |

### Windows：使用 `build.bat`

**方法一：直接點兩下（最簡單）**

1. 用「檔案總管」打開這個專案資料夾（`php-mariadb-phpmyadmin`）。
2. 找到 `build.bat`，**用滑鼠點兩下**。
3. 會跳出一個黑色視窗開始執行，第一次需要下載檔案，請耐心等候。
4. 看到類似 `PHP 8.x Development Server (http://0.0.0.0:80) started` 的文字，就代表啟動完成。
   **這個視窗不要關掉**，關掉網頁就會停止。

**方法二：用命令提示字元執行（可以看到錯誤訊息）**

如果點兩下之後視窗一閃就消失，請改用這個方法：

1. 用「檔案總管」打開這個專案資料夾。
2. 點一下上方的**網址列**（顯示資料夾路徑的地方），把文字刪掉，輸入 `cmd`，按 `Enter`。
3. 會打開一個黑色視窗（命令提示字元），而且已經在這個資料夾裡了。
4. 輸入下面這行，按 `Enter`：

   ```
   build.bat
   ```

5. 如果有錯誤，訊息會留在視窗裡，可以對照下面的「常見問題」。

### Mac / Linux：使用 `build.sh`

1. 打開「終端機」（Terminal）。
   Mac：按 `Command + 空白鍵`，輸入 `終端機` 或 `Terminal`，按 `Enter`。
2. 先輸入 `cd`，**後面空一格**（先不要按 `Enter`）。
3. 從 Finder 把專案資料夾（`php-mariadb-phpmyadmin`）**拖曳到終端機視窗裡**，路徑會自動填進去，再按 `Enter`。
4. 輸入下面這行，按 `Enter`：

   ```bash
   bash build.sh
   ```

5. 看到類似 `PHP 8.x Development Server (http://0.0.0.0:80) started` 的文字，就代表啟動完成。
   **這個視窗不要關掉**，關掉網頁就會停止。

### 打開網頁

啟動後打開瀏覽器：

- 首頁（連線測試）：http://localhost:10011/
  看到 `Connected successfully` 代表 PHP 有連上資料庫。
- phpMyAdmin：http://localhost:10011/phpmyadmin/
  帳號 `root`，密碼留空。

> ⚠️ phpMyAdmin 的網址**結尾一定要加 `/`**，少了 `/` 畫面會一片空白。

### 停止

在剛剛的黑色視窗（或終端機）裡按 `Ctrl + C`，PHP 容器就會停止並自動刪除。
Windows 如果出現 `終止批次工作 (Y/N)?`，輸入 `Y` 再按 `Enter`。

MariaDB 容器會繼續在背景執行，下次執行啟動檔時會自動重新建立。
如果想把它也關掉，可以在 Docker Desktop 的 **Containers** 頁面按停止。

## 啟動檔做了哪些事

`build.sh` 和 `build.bat` 的步驟完全一樣：

1. `docker pull`：下載最新的 PHP、MariaDB 映像檔。
2. `docker build`：用 `images/php/Dockerfile` 建立 `example-php` 映像檔。
3. 刪掉舊的 MariaDB 容器，再重新啟動一個（`example-mariadb`）。
4. 等 10 秒，讓 MariaDB 準備好。
5. 啟動 PHP 容器（`example`），並用 `--link` 連到 MariaDB。

## `--link` 的作用

啟動 PHP 容器的指令（整理成一行）：

```bash
docker run -it --rm --name example --link example-mariadb:my-mariadb -p 10011:80 example-php
```

`--link example-mariadb:my-mariadb` 的格式是 `--link <容器名稱>:<別名>`，意思是：

> 讓 `example` 容器可以用 **`my-mariadb`** 這個名字，找到 `example-mariadb` 這個容器。

所以 PHP 程式只要把主機名稱寫成 `my-mariadb` 就能連到資料庫，例如：

- `images/php/src/index.php`：`new mysqli("my-mariadb", "root", "", "mysql");`
- `images/php/conf/phpmyadmin/config.inc.php`：`$cfg['Servers'][$i]['host'] = 'my-mariadb';`

幾個重點：

- **一定要先啟動 MariaDB**，再啟動 PHP 容器，否則 `--link` 會找不到目標容器。
- MariaDB 容器**沒有用 `-p` 開 port**，所以從電腦本機連不到它，只有被 link 的 `example` 容器連得到，這樣比較安全。
- 如果把別名改掉（例如 `--link example-mariadb:db`），PHP 裡的主機名稱也要一起改成 `db`。

> 補充：`--link` 是 Docker 比較舊的寫法，現在官方建議改用自訂網路（`docker network create`）。
> 原理一樣，都是「用名字找到另一個容器」，這裡為了簡單先用 `--link`。

## 其他參數說明

| 參數 | 說明 |
|---|---|
| `-d` | 在背景執行（MariaDB） |
| `-it --rm` | 在前景執行，停止後自動刪除容器（PHP） |
| `--name` | 幫容器取名字 |
| `-p 10011:80` | 本機的 10011 port 對應到容器的 80 port |
| `-v $PWD/data/mariadb:/var/lib/mysql` | 把資料庫檔案存在本機的 `data/mariadb`，容器刪掉後資料還在（`build.bat` 裡寫成 `%cd%`） |
| `-e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1` | 允許 root 不設密碼（**僅限練習用**） |

## 常見問題

- **出現 `docker` 不是內部或外部命令 / `command not found: docker`**：Docker Desktop 沒有安裝，或安裝後還沒重新開機。
- **出現 `Cannot connect to the Docker daemon` / `error during connect`**：Docker Desktop 沒有打開，先打開它再重新執行。
- **出現 `port is already allocated`**：10011 port 已經被佔用，通常是上一次的視窗還沒關，先把它關掉再重新執行。
- **首頁出現 `Connection failed`**：MariaDB 可能還沒準備好，等幾秒再重新整理。
- **phpMyAdmin 畫面空白**：檢查網址結尾有沒有加 `/`。
