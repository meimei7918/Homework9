<?php
// 【說明】ajax1.html 呼叫的伺服器程式：把收到的 $_GET 與 $_POST 用 print_r 印出來。
//   用 curl 測試：curl -X POST -d id=123 "http://localhost:8000/ajax001.php?demo=1&b=2"
//   實際輸出：GET:Array ( [demo] => 1 [b] => 2 ) POST:Array ( [id] => 123 )，是純文字不是 JSON。
header('Access-Control-Allow-Origin: *');
// 【說明】這行宣告回應是 JSON，但下面輸出的是 print_r 文字，兩者不一致，這就是 ajax1.html 走到 error 的原因。
header('Content-Type: application/json; charset=utf-8');

// 【說明】print_r 第二個參數 1 表示「回傳字串而不是直接印出」，才能用 . 和前面的文字接起來。
echo "GET:".print_r($_GET,1);
echo "POST:".print_r($_POST,1);


