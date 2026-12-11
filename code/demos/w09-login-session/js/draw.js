// 【說明】繪圖功能，整段包在 $(function(){…}) 裡，所以在 map.js、main.js 的 ready 之後才執行。
//   先建立一個空的繪圖圖層加到地圖，再綁定 Point／LineString／Polygon、Edit、Download GeoJSON 三組按鈕。
$(function() {
  var drawSource = new ol.source.Vector();
  var drawLayer = new ol.layer.Vector({
    source: drawSource,
    style: new ol.style.Style({
      fill: new ol.style.Fill({
        color: 'rgba(255, 255, 255, 0.5)'
      }),
      stroke: new ol.style.Stroke({
        color: '#ff3333',
        width: 2
      }),
      image: new ol.style.Circle({
        radius: 7,
        fill: new ol.style.Fill({
          color: '#ff3333'
        })
      })
    })
  });
  map.addLayer(drawLayer);
  var select_interaction=undefined;
  var mouse_interaction=undefined;
  // 【說明】每次按繪圖按鈕：先移除舊的互動，再建立新的 Draw 互動；drawend（畫完一個圖徵）時就移除，所以每按一次只能畫一個。
  function setInteraction(type){
    if(select_interaction!=undefined)     map.removeInteraction(select_interaction);
    if(mouse_interaction!=undefined)      map.removeInteraction(mouse_interaction);
    mouse_interaction = new ol.interaction.Draw({
      source: drawSource,
      type: type, //Point,LineString,Polygon
    });
    mouse_interaction.on('drawend', function(event) {
      map.removeInteraction(mouse_interaction);
      mouse_interaction=undefined;             //the usage is to judge drawing or not 
    });
    map.addInteraction(mouse_interaction);
  }
  $('.btn-draw').click(function(){
    setInteraction($(this).attr('drawType'));    
  });
  
  // 【說明】Edit：建立 Select（點選）和 Modify（拖曳節點）兩個互動，Modify 只能修改被 Select 選到的圖徵。
  $('#btn-edit').click(function(){
    if(select_interaction!=undefined)     map.removeInteraction(select_interaction);
    if(mouse_interaction!=undefined)      map.removeInteraction(mouse_interaction);
    select_interaction = new ol.interaction.Select();
    mouse_interaction = new ol.interaction.Modify({   
      features: select_interaction.getFeatures()      
    });
    map.addInteraction(select_interaction);
    map.addInteraction(mouse_interaction);
  });
  
  
  // 【說明】把繪圖圖層的圖徵轉成 GeoJSON（3857 轉回 4326），做成 data: 網址設定在這個連結上，瀏覽器接著跟隨連結就會下載 draw.geojson。
  $('#btn-json').click(function(){
    //convert drawn features to geojson
    var gjsonfile = new ol.format.GeoJSON();
    var geojsonStr = gjsonfile.writeFeatures(drawSource.getFeatures(),{
      dataProjection: 'EPSG:4326',
      featureProjection: 'EPSG:3857'
    });
    //pretty print of geojson
    json=JSON.parse(geojsonStr);
    geojsonStr=JSON.stringify(json,null,' ');
    
    //download the geojson file
    var link=$(this);
    var filename="draw.geojson";
    $(link).attr('download',filename);
    $(link).attr('href','data:application/json,'+encodeURI(geojsonStr));
    console.log(geojsonStr);
  });
});