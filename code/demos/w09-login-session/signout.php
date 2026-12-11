<?
  // 【說明】登出訊息。由 funs.php 的 isAuthenticated() 在偵測到 ?signout 時 include 進來，接著 isAuthenticated() 回傳 false，
  //   index.php 又會 include authenticate.php，所以實測登出那一頁會同時看到「成功登出」和登入表單。
  require_once(__DIR__."/funs.php");
  ?>
  <div class="container">
    <div style='margin-top:90px'>
      <center>
      <b class='text-info'>成功登出,3秒後返回首頁</b>
      </center>
      <!-- 【說明】瀏覽器看到這個 meta 後等 3 秒，自動重新請求 index.php（不帶 ?signout），這時已經沒有登入狀態，就只剩登入表單。 -->
      <meta http-equiv="refresh" content="3;url=index.php" />
    </div>
  </div>
  
<?php
?>