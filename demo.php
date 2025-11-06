

<style type="text/css">
        html,body {height: 100%;margin: 0;padding: 0;}
        #map-canvas{height: 100%;width: 100%;}
        #over_map {position: absolute;background-color: transparent;top: 60px;right: 15px;z-index: 99;}
        button {font-size: 14px;background: blue;color: white;border: none;padding: 10px;border-radius: 10px;}
        button:hover, button:focus {background: red;}
        span {color: red;background: white;padding: 10px;border-radius: 10px;}
</style>
<script type="text/javascript" 	src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBEhQvxsKoVY35Z5QZ8iEV8u73tWzfn5VY">
</script>
<script src="https://unpkg.com/travel-marker/dist/travel-marker.umd.js" > </script>
<script
  src="https://code.jquery.com/jquery-3.5.1.min.js"
  integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
  crossorigin="anonymous"></script>

<script type="text/javascript">


//var mierda= [[51.51324,-0.09909000000000001],[51.5133,-0.09908],[51.5133,-0.09908],[51.513290000000005,-0.09895000000000001],[51.513290000000005,-0.09885000000000001],[51.513290000000005,-0.09871],[51.513290000000005,-0.09861],[51.513290000000005,-0.0985],[51.513290000000005,-0.09838000000000001],[51.51328,-0.09826000000000001],[51.51328,-0.09826000000000001],[51.5133,-0.09816000000000001],[51.51332000000001,-0.0981],[51.51334000000001,-0.09806000000000001],[51.51339,-0.098],[51.513400000000004,-0.09791000000000001],[51.51342,-0.09781000000000001],[51.51343000000001,-0.09767],[51.513450000000006,-0.09756000000000001],[51.51346,-0.09748000000000001],[51.51346,-0.09741000000000001],[51.513470000000005,-0.09732],[51.51344,-0.09719000000000001],[51.51342,-0.09705000000000001],[51.51341000000001,-0.09694000000000001],[51.51339,-0.09681000000000001],[51.513360000000006,-0.09648000000000001],[51.51335,-0.09634000000000001],[51.51335,-0.09634000000000001],[51.51342,-0.09634000000000001],[51.513470000000005,-0.09634000000000001],[51.51350000000001,-0.09633000000000001],[51.513540000000006,-0.09634000000000001],[51.513580000000005,-0.09634000000000001],[51.51364,-0.09636],[51.51368,-0.09637000000000001],[51.513720000000006,-0.09638000000000001],[51.51375,-0.09639],[51.5138,-0.09642],[51.513830000000006,-0.09643],[51.513850000000005,-0.09644000000000001],[51.513870000000004,-0.09646],[51.51391,-0.09649],[51.513960000000004,-0.09652000000000001],[51.51399000000001,-0.09656],[51.514030000000005,-0.09659000000000001],[51.514120000000005,-0.09671],[51.514160000000004,-0.09675],[51.514210000000006,-0.09680000000000001],[51.51424,-0.09685],[51.514250000000004,-0.09688000000000001],[51.51428000000001,-0.09690000000000001],[51.514300000000006,-0.09692],[51.51433,-0.09693],[51.51437000000001,-0.09694000000000001],[51.514410000000005,-0.09695000000000001],[51.51447,-0.09694000000000001],[51.514520000000005,-0.09694000000000001],[51.51462,-0.09693],[51.51462,-0.09693],[51.514610000000005,-0.09681000000000001],[51.51456,-0.09655000000000001],[51.514540000000004,-0.09644000000000001],[51.514480000000006,-0.09621],[51.514430000000004,-0.09595000000000001],[51.514410000000005,-0.09586000000000001],[51.51435000000001,-0.09552000000000001],[51.514320000000005,-0.09534000000000001],[51.51429,-0.09508000000000001],[51.51422,-0.09473000000000001],[51.5142,-0.09461000000000001],[51.51418,-0.09445],[51.514140000000005,-0.09419000000000001],[51.514140000000005,-0.09419000000000001],[51.51437000000001,-0.09411000000000001],[51.51455000000001,-0.09404000000000001],[51.51456,-0.09404000000000001],[51.51458,-0.09402],[51.514590000000005,-0.09401000000000001],[51.514630000000004,-0.09396],[51.514660000000006,-0.09394000000000001],[51.51476,-0.09382000000000001],[51.51485,-0.09374],[51.51489,-0.0937],[51.51494,-0.09365000000000001],[51.51500000000001,-0.09361000000000001],[51.51507,-0.09357000000000001],[51.515100000000004,-0.09354000000000001],[51.51512,-0.09353],[51.515170000000005,-0.09350000000000001],[51.51527,-0.09345],[51.51532,-0.09343000000000001],[51.515370000000004,-0.09340000000000001],[51.51543,-0.09336000000000001],[51.51543,-0.09336000000000001],[51.51538000000001,-0.09323000000000001],[51.5153,-0.09307000000000001],[51.51527,-0.09301000000000001],[51.515260000000005,-0.09296],[51.515240000000006,-0.09293000000000001],[51.51523,-0.09288],[51.51520000000001,-0.09273],[51.51518,-0.0926],[51.515150000000006,-0.09245],[51.51511000000001,-0.09213],[51.51503,-0.09135],[51.514990000000004,-0.09107000000000001],[51.51494,-0.09061000000000001],[51.51491000000001,-0.09035000000000001],[51.51491000000001,-0.09035000000000001],[51.51489,-0.09018000000000001],[51.514810000000004,-0.08967000000000001],[51.514790000000005,-0.08956],[51.514770000000006,-0.08943000000000001],[51.51475000000001,-0.08932000000000001],[51.51475000000001,-0.08926],[51.51473000000001,-0.08912],[51.514720000000004,-0.08901],[51.514700000000005,-0.08884],[51.514680000000006,-0.08856000000000001],[51.51467,-0.08845],[51.51467,-0.0884],[51.51465,-0.08808],[51.51464000000001,-0.08783],[51.514630000000004,-0.08779],[51.514630000000004,-0.08779],[51.51447,-0.08767000000000001],[51.51433,-0.08758],[51.514140000000005,-0.08743000000000001],[51.513920000000006,-0.08728000000000001],[51.513920000000006,-0.08728000000000001],[51.513960000000004,-0.08704],[51.514010000000006,-0.08681000000000001],[51.514030000000005,-0.08672],[51.514050000000005,-0.08665],[51.514070000000004,-0.08657000000000001],[51.514100000000006,-0.08646000000000001],[51.51411,-0.0864],[51.514120000000005,-0.08633],[51.514120000000005,-0.08620000000000001],[51.514140000000005,-0.08593],[51.514160000000004,-0.08578000000000001],[51.514160000000004,-0.08567000000000001],[51.514190000000006,-0.08545000000000001],[51.5142,-0.08537],[51.51424,-0.08509000000000001],[51.51429,-0.08482],[51.51431,-0.08469],[51.51435000000001,-0.08441000000000001],[51.5144,-0.08415],[51.51442,-0.08402000000000001],[51.51442,-0.08396],[51.514430000000004,-0.08391000000000001],[51.514430000000004,-0.08386],[51.514430000000004,-0.08380000000000001],[51.51442,-0.08374000000000001],[51.5144,-0.08366000000000001],[51.5144,-0.08366000000000001],[51.51446000000001,-0.08358],[51.51453000000001,-0.0835],[51.51464000000001,-0.08336],[51.51473000000001,-0.08322],[51.51489,-0.083],[51.51493000000001,-0.08295000000000001],[51.51493000000001,-0.08295000000000001],[51.514880000000005,-0.08285000000000001],[51.5148,-0.08264],[51.51478,-0.08261],[51.514770000000006,-0.08257],[51.514770000000006,-0.08256000000000001],[51.51476,-0.08252000000000001],[51.51475000000001,-0.08248000000000001],[51.51474,-0.08237000000000001],[51.514720000000004,-0.08226000000000001],[51.51469,-0.08214],[51.51467,-0.08207],[51.514660000000006,-0.08204],[51.51464000000001,-0.08201000000000001],[51.51462,-0.08198000000000001],[51.514590000000005,-0.08195000000000001],[51.51455000000001,-0.08191000000000001],[51.51451,-0.08188000000000001],[51.51451,-0.08188000000000001],[51.514520000000005,-0.08135],[51.514520000000005,-0.08132],[51.51451,-0.08129],[51.514500000000005,-0.08125],[51.51449,-0.08118],[51.514430000000004,-0.08099],[51.514430000000004,-0.08099],[51.51455000000001,-0.0809],[51.5146,-0.08088000000000001],[51.51464000000001,-0.08085],[51.51475000000001,-0.08080000000000001],[51.51478,-0.08078]];
//console.table(mierda);

//var locationData=[[51.51324,-0.09909000000000001]];

var unitID="359633106062214";
var time="2020/08/17/07:42";
var time2="2020/08/17/13:42";

//creo mi arreglo de test
var locationData=[];
var locationDataN=[];

function llenarArreglo(){
$.ajax({
  type: "GET",
  url: "get_mapa.php?unitID=" + unitID + "&time=" + time + "&time2=" + time2,
  dataType: 'JSON',
  async: false,
  success: function(datos) {
        $.each(datos, function(i, item){
          locationData.push(new google.maps.LatLng(item.GPSPoint_lat,item.GPSPoint_lon));
        });
        handleData();
      }
  })
}





function llenarArregloN(){
$.ajax({
  type: "GET",
  url: "get_mapa.php?unitID=" + unitID + "&time=" + time + "&time2=" + time2,
  dataType: 'JSON',
  async: false,
  success: function(datos) {
    var dataJson = eval(datos);
    
        for (var i in dataJson) {
          var newData = []; 
          newData.push(dataJson[i].GPSPoint_lat);
          newData.push(dataJson[i].GPSPoint_lon);
          locationDataN.push(newData);
          //locationDataN.push(dataJson[i].GPSPoint_lat, dataJson[i].GPSPoint_lon);         
        }
      }
  })
}


function handleData() {
//console.log("imprimiendo locationData");
//console.log(locationData);
}

llenarArreglo();

var map, line, marker;
var TravelMarker=travelMarker.TravelMarker;
speedMultiplier= 1; // speedMultiplier to control animation speed

function iniciar()
{
    var dato = google.maps;
    var inicio = new google.maps.LatLng(-12.0662, -76.9908),
    opciones = {center: inicio,zoom: 12,mapTypeId: google.maps.MapTypeId.ROADMAP};
    map = new google.maps.Map(document.getElementById("map-canvas"), opciones);
    mockDirections();
}



function mockDirections() {
    
//var locationArray = locationData.map(l => new google.maps.LatLng(l[0], l[1]));

var locationArray=locationData.slice(0);
llenarArregloN();


console.table(locationDataN);

console.log(locationDataN.length)
/*
for (let i = 0; i < locationDataN.length; i++) {
    //var innerArrayLength = locationDataN[i].length;
    //console.log('Posicion [ ' + i + '] = ' + locationDataN[i][0][0]);

    /*
    for (let j = 0; j < innerArrayLength; j++) {
        console.log('Posicion [ ' + i + ',' + j + '] = ' + locationDataN[i][j]);
    }
    
}
*/


 console.log(locationDataN[locationDataN.length-1][0]);
 console.log(locationDataN[locationDataN.length-1][1]);




    line = new google.maps.Polyline({
      strokeOpacity: 0.5,
      path: [],
      map: map
    });
    
    locationArray.forEach(l => this.line.getPath().push(l));

  
    //primer elemento

    var start = new google.maps.LatLng(locationDataN[0][0],locationDataN[0][1]);
    var end = new google.maps.LatLng(locationDataN[locationDataN.length-1][0],locationDataN[locationDataN.length-1][1]);

    var startMarker = new google.maps.Marker({position: start, map: map, label: 'Inicio'});
    var endMarker = new google.maps.Marker({position: end, map: map, label: 'Fin'});
    initRoute();
  }


  function initRoute() {
  var route = line.getPath().getArray();
  // options
  var options = {
    map: map,  // map object
    speed: 50, // default 10 , animation speed
    interval: 10, //default 10, marker refresh time
    speedMultiplier: speedMultiplier,
    markerOptions: { 
      title: 'Travel Marker',
      animation: google.maps.Animation.DROP,
      icon: {
        url: 'https://i.imgur.com/eTYW75M.png',
        animation: google.maps.Animation.DROP,
        // This marker is 20 pixels wide by 32 pixels high.
        // size: new google.maps.Size(256, 256),
        scaledSize: new google.maps.Size(128, 128),
        // The origin for this image is (0, 0).
        origin: new google.maps.Point(0, 0),
        // The anchor for this image is the base of the flagpole at (0, 32).
        anchor: new google.maps.Point(53, 110)
      }
    },
  };

    marker = new TravelMarker(options);
    marker.addLocation(route);
    //setTimeout(play, 2000);
  
  }


// play animation
function play() {
  marker.play();
}

// pause animation
function pause() {
  marker.pause();
}

// reset animation
function reset() {
  marker.reset();
}

// jump to next location
function next() {
  marker.next();
}

// jump to previous location
function prev() {
  marker.prev();
}


function fast() {
  speedMultiplier*=2;
  document.getElementById('speed').innerHTML = 'Speed: ' + speedMultiplier + 'x';
  marker.setSpeedMultiplier(speedMultiplier)
}

// slow motion
function slow() {
  speedMultiplier/=2;
  document.getElementById('speed').innerHTML = 'Speed: ' + speedMultiplier + 'x';
  marker.setSpeedMultiplier(speedMultiplier)
}


</script>


<body onload="iniciar();">
<div id="map-canvas"></div>
<div id="over_map">

<div class="controls">
      <button onclick="play()">Iniciar</button>
      <button onclick="pause()">Pausa</button>
      <button onclick="reset()">Resetear</button>
      <button onclick="next()">Siguiente</button>
      <button onclick="prev()">Anterior</button>
      <button onclick="fast()">Rapido</button>
      <span id="speed">Velocidad: 1x</span>
      <button onclick="slow()">Lento</button>
</div>


</div>
</body>