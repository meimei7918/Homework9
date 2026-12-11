<?php
// 【說明】載入 mysql 類別的定義。這一行執行完並不會連線，要到下面 new mysql(...) 才真正連到資料庫。
// 【說明】用老師的 mysql 類別（mysql.php）連到 MariaDB，做兩件事：
//   1. 查詢 airportmetro 資料表裡的「地下車站」並逐筆印出。
//   2. 檢查 aMetro 資料表是否存在；不存在就建立，再把 aMwithN.csv 一行一行寫進去。
//   執行順序：require mysql.php → 設定連線資訊 → 第一個 try（查詢）→ 第二個 try（建表與匯入）。
//   使用方式：放在 images/php/src/，重新執行 build 檔後開 http://localhost:10011/getdata.php 。
//   注意：這份檔案是上課時加過中文註解的版本，老師原本的註解以英文為主。
require_once("mysql.php");

$db_servername = "my-mariadb";     //db.sgis.tw   //localhost
$db_username = "root";           //your user name
// [網站版修改] 原本這裡寫著資料庫密碼，公開網站不放密碼；在自己電腦上執行時請填入你自己的密碼。
$db_password = "";           
$db_database = "webgis";
$db_port = "3306";                //database port, default:3306

try {     // 連線至DB
  $db = new mysql($db_servername,$db_port,$db_username,$db_password,$db_database);
  // 【說明】SQL 裡的 :stype 是具名占位符；實際的值放在下一行的陣列 ['stype'=>'地下車站']，由 PDO 綁定，所以不會被當成 SQL 指令（防 SQL injection）。
  //   資料表名稱 airportmetro 是全小寫。Linux 上的 MariaDB 資料表名稱區分大小寫，如果你在 phpMyAdmin 建的是 airportMetro，
  //   這裡會出現 Database error! 和 Table 'webgis.airportmetro' doesn't exist（實測），程式會繼續往下跑第二部分。
  $sql="SELECT * FROM {$db_database}.`airportmetro` WHERE `stype`=:stype"; 
  //select的SQL語法 
  //SELECT *(all) FROM {$db_database}(變數用{}).`airportmetro`(.`table`) WHERE `stype`=:stype(條件= :(條件)，一定要冒號)"

  if(($rss=$db->query($sql,[ //db連線成功->執行query sql語法，$sql, [(array)]
    'stype'=>'地下車站'       //定義變數
  ]))!==false){
    //echo var_dump($rss);
    // 【說明】query() 成功時回傳「每一列是一個關聯陣列」的陣列，所以用 foreach 逐列取出，用 $rs['欄位名'] 讀值。
    //   實測（資料表有 24 筆時）印出 8 行地下車站，例如：A1(台北車站),地下車站,25.048808,121.514055
    foreach($rss as $rs){ //data=array, 所以用foreach的方式讀取跟印出
      // var_dump(); //可以用這個印出array
      echo "{$rs['name']},{$rs['stype']},{$rs['lat']},{$rs['lng']}<br />\n"; //{}是在字串內輸出陣列元素
      //$rs['key'], {$rs['key]}是為了只取
    }
  }
}catch(PDOException $e){
  $db = false;
  echo "[error] database connect error.\n";
  exit;
}/**/

//create table

// 【說明】第二部分：建立 aMetro 資料表並匯入 CSV。
$tableName="aMetro";
try {     // 連線至DB
  $db = new mysql($db_servername,$db_port,$db_username,$db_password,$db_database);
  $sql="show tables like '%{$tableName}%'";

  // 【說明】show tables like '%aMetro%' 找不到時，query() 回傳空陣列 []；PHP 裡 [] != NULL 為 false，所以走 else 建表。
  //   找得到時印出 var_dump 與「aMetro exists !!」，不會重複匯入。
  if(($rss=$db->query($sql))!= NULL){
    var_dump($rss);
    echo "{$tableName} exists !!";
  }else{
     // 創建新資料表，要先觀察資料本身的欄位 -> 其實是字串的串接，所以是 "" . "" .""這種寫法
    //建立table也要考量column本身的設定(index key, NULL, int/char等等)，follow SQL語法
    $sql =  "create table if not exists `{$tableName}` ( ".
          "  `uid` int(11) not NULL PRIMARY KEY auto_increment, ".
          "  `name` varchar(12) not NULL, ".          
          "  `lat` decimal(8,6), ". //已知且規定小數點後6位
          "  `lng` decimal(9,6), ".
          "  `stype` varchar(4), ".
          "  `csNum` int(11) ".
          ") engine=innodb default charset=utf8mb4 collate=utf8mb4_unicode_ci;";
          //mb4:一個中文用4個character儲存，可以儲存異體字
          //collate:大小寫不分

    //echo $sql;
    $db->query($sql); //execute
    echo "{$tableName} has been created.";

    $filename="aMwithN.csv";
    echo "<pre>";
    var_dump(file_exists($filename));
    var_dump(file($filename));
    echo "</pre>";
    //insert data into table
    // 【說明】file() 把整個檔案讀成陣列，一行一個元素（每行結尾的換行字元還在），$lineNum 從 0 開始。
    $lines=file($filename);
    foreach($lines as $lineNum=>$line){
      $items=explode(",",$line);
      // 【說明】只有 $lineNum>0（跳過標題列）才把 $sql 換成 INSERT；但下面的 $db->query(...) 寫在 if 外面，
      //   所以第 0 行（標題列）會拿「CREATE TABLE」那句 SQL 去綁定 5 個參數，出現
      //   SQLSTATE[HY093]: Invalid parameter number（實測）。之後的 24 行都正常寫入。
      //   修法：把 $db->query(...) 移進 if 的大括號裡。
      if($lineNum>0){
        echo print_r($items,1);
        $sql="insert into `{$db_database}`.`{$tableName}` (`uid`,`name`,`lat`,`lng`,`stype`,`csNum`) VALUES (NULL,:name,:lat,:lng,:stype,:csNum);";
      } //插入資料

        //echo "<pre>{$sql}</pre>";
        $db->query($sql,[
          'name'=>$items[1],
          'lat'=>$items[2],
          'lng'=>$items[3],
          'stype'=>$items[4],
          'csNum'=>$items[5]
        ]);    
    }
  }
  // 【說明】這行在 if／else 外面：就算資料表早就存在、什麼都沒匯入，也會印出 data have been inserted!!（實測第二次執行就是這樣）。
  echo "{$tableName} data have been inserted!!";
 
}catch(PDOException $e){
  $db = false;
  echo "[error] database connect error.\n";
  exit;
}/**/