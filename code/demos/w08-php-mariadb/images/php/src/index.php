<?php
// 【說明】網站首頁 http://localhost:10011/ ：測試 PHP 能不能連到 MariaDB。
//   主機名稱 my-mariadb 不是真的網址，而是 build 檔 docker run 時用 --link example-mariadb:my-mariadb 取的別名。
//   帳號 root、密碼空字串（MariaDB 容器用 MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 啟動），連的是系統內建的 mysql 資料庫。
//   實測：連線成功時輸出 Connected successfully。
# 連線到 mariadb (my-mariadb)
$conn = new mysqli("my-mariadb", "root", "", "mysql");

// 【說明】注意：PHP 8.1 起 mysqli 預設連線失敗就丟出例外（mysqli_sql_exception），程式直接停在上一行，
//   所以這個 if 實際上不會執行，看不到 Connection failed，而是 Fatal error: Uncaught mysqli_sql_exception。
//   99.php.ini 又設了 display_errors = Off，瀏覽器只會看到空白頁（HTTP 500）。
//   想看到錯誤訊息：把 99.php.ini 改成 display_errors = On，或把連線包在 try { } catch (mysqli_sql_exception $e) { } 裡。
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
$conn->close();
