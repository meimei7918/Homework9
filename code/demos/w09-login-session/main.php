<?
  // 【說明】登入成功後的地圖系統畫面，由 index.php include。PHP 只負責輸出這段 HTML，地圖是瀏覽器收到後才由下面三支 JS 建立的。
  require_once(__DIR__."/funs.php");
?><nav class="nav navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand">WebGIS 展示系統</a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li><a data-toggle="tab" href="#layerlist" id="nav_layerlist">圖層列表</a></li>
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#">功能選單<span class="caret"></span></a>
            <ul class="dropdown-menu">
                <li><a href="#" id="fun1">功能1</a></li>
                <li><a href="#" id="fun2">功能2</a></li>
            </ul>
        </li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <!-- 【說明】登出按鈕只是一個連結：href="?signout" 會請求目前網址（index.php）並加上 signout 參數，由 funs.php 處理登出。 -->
        <li><a id="logout" href="?signout"><span class="glyphicon glyphicon-log-out"></span>登出</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- 【說明】注意：index.php 外層已經有一個 id="container"，這裡又一個，同一頁出現兩個相同 id。
     main.js 的 $("#container") 只會選到第一個（index.php 那個）。 -->
<div id="container" style='height: 100%;'>
  <div id="sidebar" style="display:none">
    <div id="accordion">
      <h3>圖層列表<button type="button" id="btn-hide" class="btn btn-xs btn-default pull-right" id="sidebar-hide-btn"><i class="fa fa-chevron-left"></i></button></h3>
      <div id="acc_layerlist">
        <h4 id="baselayerlist">基本底圖</h4>
        <h4 id="overlayerlist">套疊圖資</h4>
      </div>
      <h3>資料查詢</h3>
      <div id="query_data">
        <div role="form">
          <div class="form-group">
            <label for="tid" class="text-inline">
                請輸入文字
            </label>
            <input type="text" id="tid" class="form-control" name="tid"/>
            <span></span>
          </div>
        </div>
      </div>
      <h3>繪圖</h3>
      <div id="draw_data">
        <button class='btn btn-info btn-draw' id='btn-line' drawType='Point'>Point</button>
        <button class='btn btn-info btn-draw' id='btn-line' drawType='LineString'>LineString</button>
        <button class='btn btn-info btn-draw' id='btn-line' drawType='Polygon'>Polygon</button>
        <br />
        <button class='btn btn-warning' id='btn-edit'>Edit</button><br />
        <a href='javascript:void(0);' class='btn btn-info' id='btn-json'>Download GeoJSON</a>
      </div>
    </div>
  </div>
  <div id="map"></div>
</div>
<!-- 【說明】三支 JS 依照這個順序執行：map.js 建立 map 物件與圖層 → main.js 用到 map → draw.js 也用到 map。
     必須放在 <div id="map"> 之後，因為 map.js 一執行就要找到這個 div；順序對調就會出錯。 -->
<script src="./js/map.js"></script>         <!-- include map.js here because it must appear after <div id="map"> -->
<script src="./js/main.js"></script>
<script src="./js/draw.js"></script>