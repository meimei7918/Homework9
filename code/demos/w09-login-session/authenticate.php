<?
  // 【說明】登入表單。只會在 isAuthenticated() 回傳 false 時被 index.php include 進來，自己不能單獨開（會 404）。
  //   按 Sign in 時，瀏覽器用 POST 把 user、pswd 兩個欄位送到 index.php，整個流程從 index.php 第 1 行重新跑一次。
  require_once(__DIR__."/funs.php");
  ?>
  <div class="container">
    <div class=''>
      <h2>Sign in</h2>
      <form class='form-horizontal' method='post' action='index.php'>
        <div class='form-group'>
          <label for='user' class='col-md-2 control-label'>Account ID</label>
          <div class='col-md-10'>
            <input type='text' class='form-control' id='user' name='user' placeholder='Account ID' autocomplete='false' value="" />
          </div>
        </div>
        <div class='form-group'>
          <label for='pswd' class='col-md-2 control-label'>Password</label>
          <div class='col-md-10'>
            <input type='password' class='form-control' id='pswd' name='pswd' placeholder='Enter your password' autocomplete='false' value="">
          </div>
        </div>
        <div class='form-group'>
          <div class='col-md-offset-2 col-md-10'>
            <button type='submit' class='btn btn-primary' id='loginBtn'>Sign in</button>
          </div>
        </div>
        <div class='form-group'>
          <div class='col-md-offset-2 col-md-10'>
            <?php
            // 【說明】能執行到這裡代表 isAuthenticated() 回傳了 false；如果這次請求又有 POST user，就表示剛剛送出的帳密是錯的，
            //   所以顯示「帳號或密碼錯誤」。第一次打開頁面沒有 POST，就不顯示。
            if(isset($_POST['user'])){  //當有傳送帳號資訊時,且會執行至此處,則表示帳號密碼錯誤
              echo "<b class='text-danger'>帳號或密碼錯誤</b>";
            }
            ?>
          </div>
        </div>
      </form>
    </div>
    <style>
      #loginBtn{
        padding: 6px 12px;
      }
    </style>
<?php
?>