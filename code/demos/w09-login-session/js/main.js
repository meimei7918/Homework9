// 【說明】版面控制。載入時先執行最下面的 updateSize()（第一次建立 Accordion、重算地圖大小），
//   再等 DOM 載入完成後執行 $(function(){…}) 綁定按鈕事件。
$(function() {
  // 【說明】按導覽列「圖層列表」：顯示／隱藏側邊欄，展開第一個區塊，然後重算地圖大小。
  $("#nav_layerlist").click(function() {
      $("#sidebar").toggle();
      $("#accordion").accordion("option", { active: 0 });
      updateSize();
  });
  $("#btn-hide").click(function() {
      $("#sidebar").hide();
      updateSize();
  });
  $(window).resize(function() {
      updateSize();
  });  
});

// 【說明】這一行不在 $(function) 裡，main.js 一載入就執行；能成功是因為 main.php 已經把側邊欄和地圖的 HTML 輸出在這支檔案之前。
updateSize();

// 【說明】容器高度 = 視窗高度 − 導覽列高度；側邊欄出現或消失、視窗縮放時都要呼叫 map.updateSize()，否則地圖會變形或留白。
function updateSize(){
  $("#container").css("height", $(window).height() - $("nav").height());
  $("#accordion").accordion({        //jQuery UI 
      heightStyle: "fill",
  });
   map.updateSize();
  $("#accordion").accordion("refresh");   
}
