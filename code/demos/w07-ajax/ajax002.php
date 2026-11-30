<?php
// 【說明】允許任何網站的網頁讀取這個回應（CORS）。只有跨來源呼叫時才需要；同一台伺服器上的 ajax2.html 不需要。
// 【說明】ajax2.html 呼叫的伺服器程式：把 $_GET 與 $_POST 包成一個關聯陣列，用 json_encode 轉成 JSON 回傳。
//   實際輸出（JSON_PRETTY_PRINT 有排版）：{ "GET": {"demo": "1", "b": "2"}, "POST": {"id": "123"} }
//   注意數字都變成字串：從網址或表單收到的值一律是字串。
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

echo json_encode(array(
  "GET"=>$_GET,
  "POST"=>$_POST,
),JSON_PRETTY_PRINT);

