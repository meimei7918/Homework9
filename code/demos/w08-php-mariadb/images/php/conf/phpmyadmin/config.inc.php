<?php
// 【說明】phpMyAdmin 的設定檔，Dockerfile 會把它複製進 /app/phpmyadmin/。
//   這幾行就是講義「Enable a login page」那一步：auth_type 用 cookie 才會出現登入頁。
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_DEPRECATED);

// 【說明】cookie 登入用來加密的金鑰，空白時 phpMyAdmin 會在頁面下方提醒；練習環境可以不理，正式環境要填一串 32 字元的亂碼。
$cfg['blowfish_secret'] = ''; /* YOU MUST FILL IN THIS FOR COOKIE AUTH! */
$i = 0;
$i++;
// 【說明】host 寫 my-mariadb，和 index.php 一樣靠 --link 的別名找到資料庫容器；port 3306 是 MariaDB 預設的連接埠。
$cfg['Servers'][$i]['host'] = 'my-mariadb';
$cfg['Servers'][$i]['port'] = 3306;
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['compress'] = false;
// 【說明】允許用空白密碼登入（root 目前沒有密碼）。照講義幫 root 設好密碼後，可以把這行改成 false。
$cfg['Servers'][$i]['AllowNoPassword'] = true;
$cfg['UploadDir'] = '';
$cfg['SaveDir'] = '';