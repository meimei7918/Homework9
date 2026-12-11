<?php
  // 【說明】整個系統唯一的入口。每一次請求（第一次打開、送出帳密、按登出）都是從這個檔案的第 1 行開始執行。
  //   執行順序：① require_once funs.php（啟動 session、定義函式、檢查入口）→ ② 輸出 head（載入 CSS 與 JS 函式庫）
  //   → ③ 在 body 裡呼叫 isAuthenticated() 決定要 include 哪一個畫面。
  //   使用方式：在資料夾執行 php -S localhost:8000，開 http://localhost:8000/ ，帳號 test、密碼 abc@123456。
  require_once(__DIR__."/funs.php");
?><!DOCTYPE html>
<html lang="zh-TW">
  <head>
    <title>WebGIS demo system</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- 【說明】head 裡的 CSS 和 JS 不管有沒有登入都會載入（登入頁也會下載 OpenLayers）。
         OpenLayers 5.3.0 是從 cdn.rawgit.com 載入，RawGit 已在 2019 年停止服務，載不到時地圖會是空白；Bootstrap 是 http 網址。 -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/bar_style.css">
    <link rel="stylesheet" href="./css/style.css" type="text/css">
    <link rel="stylesheet" href="https://cdn.rawgit.com/openlayers/openlayers.github.io/master/en/v5.3.0/css/ol.css" type="text/css">
    <script src="https://cdn.rawgit.com/openlayers/openlayers.github.io/master/en/v5.3.0/build/ol.js"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/proj4js/2.4.4/proj4.js'></script>
  </head>
  <body>
    <div id="container">
      <?
        // 【說明】這裡決定畫面：isAuthenticated() 回傳 true 就把 main.php（地圖系統）的內容插進來，false 就插入 authenticate.php（登入表單）。
        //   include 是在伺服器端把另一個檔案的輸出貼進這個位置，瀏覽器只會收到一份完整的 HTML。
        if(isAuthenticated())
          include(__DIR__."/main.php");
        else
          include(__DIR__."/authenticate.php");
      ?>
    </div>
  </body>
</html>
