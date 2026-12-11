<?php
// 【說明】共用函式檔，被 index.php、authenticate.php、main.php、signout.php 用 require_once 載入；同一次請求只會執行一次。
//   從上到下會做三件事：啟動 session → 定義 isAuthenticated、isIndex、stop 三個函式 → 檢查是不是從 index.php 進來。

######################################################################
#
# enable php session 
#
######################################################################
//簡易寫法,但是容易出錯
//session_start();
//複雜且較安全的寫法 (當php非在cli環境下執行,且尚未執行過session_start())
// 【說明】session_start() 會讀取瀏覽器送來的 PHPSESSID cookie，找到伺服器上對應的 session 檔，把內容放進 $_SESSION；
//   沒有 cookie 時就建立新的 session，並在回應裡加上 Set-Cookie: PHPSESSID=…（實測第一次開啟就會收到）。
//   加上判斷是為了：在命令列（cli）執行時不開 session，以及避免重複呼叫 session_start() 產生警告。
if(php_sapi_name()!= "cli" && session_status() == PHP_SESSION_NONE) 
  session_start();


//是否已經通過登入認證
// 【說明】回傳「目前是否已登入」，同時處理登出與登入。依序檢查：
//   ① 網址有 ?signout → 清掉 $_SESSION['authenticated']、輸出登出訊息、回傳 false。
//   ② 還沒登入，而且這次請求有 POST 帳號 → 比對帳密，正確就設 $_SESSION['authenticated']=true。
//   ③ 最後只看 $_SESSION['authenticated'] 有沒有設定，決定回傳 true 或 false。
function isAuthenticated(){
  if(isset($_GET['signout'])){  //當觸發登出時
    // 【說明】只刪掉這一個 session 變數，session 本身和 PHPSESSID cookie 還在（實測登出後 session 檔變成空的，但 ID 不變）。
    //   要完全清除可以再加 session_destroy()。
    unset($_SESSION['authenticated']);  //解除session:authenticated
    include(__DIR__."/signout.php");
    return false;
  }else if(!isset($_SESSION['authenticated'])){
    if(isset($_POST['user'])){  //當有登入動作時,進行帳號密碼判斷
      // 【說明】帳密寫死在程式裡，只是示範。只送 user 沒送 pswd 時，PHP 8 會出現 Warning: Undefined array key "pswd"（實測）。
      //   帳密正確時寫入 $_SESSION['authenticated']=true；PHP 在這次請求結束時才把它存進 session 檔（實測內容是 authenticated|b:1;）。
      if($_POST['user']=='test' && $_POST['pswd']=='abc@123456'){ //簡易的帳號密碼判斷,未來可更改為使用資料庫判斷
        $_SESSION['authenticated']=true;
      }
    }
  }
  
  if(isset($_SESSION['authenticated']))
    return true;
  else
    return false; //回傳false,讓後面的程式知道還沒有通過登入認證
}

//是否從首頁進入
// 【說明】$_SERVER['SCRIPT_NAME'] 是瀏覽器這次請求的 PHP 檔。被 include 的檔案不會改變它，所以從 index.php 進來時永遠是 index.php。
function isIndex(){
  if(basename($_SERVER['SCRIPT_NAME'])=='index.php')    //$_SERVER['SCRIPT_NAME'] 執行中的PHP的檔名
    return true;
  else
    return false;
}

function stop(){
  header("HTTP/1.0 404 Not Found");
  exit;
}

//禁止從非index.php進入
// 【說明】直接在網址打 main.php、funs.php、signout.php、authenticate.php 時，SCRIPT_NAME 不是 index.php，
//   就呼叫 stop() 回傳 404 並結束（實測四個檔都是 404 空白頁）。這樣地圖頁就不能繞過登入直接打開。
if(!isIndex()){
  stop();
}