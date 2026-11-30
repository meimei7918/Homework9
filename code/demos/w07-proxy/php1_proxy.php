<?php
// 【說明】Proxy 程式：在伺服器端用 file_get_contents 讀取外部 API，檢查是合法 JSON 後再原樣輸出給前端。
//   伺服器端抓資料不受瀏覽器同源政策限制，所以能拿到前端拿不到的資料。
//   實際執行：沙盒連不到 mw.cbe.tw，結果是 Warning 加上 HTTP 500；改指向本機的測試 JSON 則正常輸出排版過的 JSON。
//header('Access-Control-Allow-Origin: https://chiaoling.com');
//header('Access-Control-Allow-Origin: http://localhost:38402');
//header('Access-Control-Allow-Origin: *');
//echo file_get_contents("https://traffic.tainan.gov.tw/opendata/0d56af62-d124-4d85-b4c0-12160eb07e8e?format=json");


// 【說明】讀取失敗（網址錯、連不上）時回傳 false，同時產生 Warning。
$m=file_get_contents("https://mw.cbe.tw/receiver/info");

if($m!==false){
  // 【說明】第二個參數 1：轉成關聯陣列而不是物件。來源不是合法 JSON 時，json_last_error() 不等於 JSON_ERROR_NONE，
  //   這時程式什麼都不輸出、狀態碼仍是 200，前端用 dataType:'json' 解析空字串就會進 error。
  $data=json_decode($m,1);
  if(json_last_error()==JSON_ERROR_NONE){
    header('Content-Type: application/json; charset=utf-8');
    // 【說明】384 = 256 + 128 = JSON_UNESCAPED_UNICODE（中文不轉成 \u 碼）加上 JSON_PRETTY_PRINT（換行縮排）。
    //   斜線仍會被跳脫成 \/，要保留斜線需再加 JSON_UNESCAPED_SLASHES（64）。
    echo json_encode($data,384);
  }
} else {
  // 【說明】第一個參數不是標準的「名稱: 值」格式，但第三個參數 500 仍會把狀態碼設成 500，所以效果是回傳 500 錯誤。
  header('500 Internal Server Error', true, 500);
}

