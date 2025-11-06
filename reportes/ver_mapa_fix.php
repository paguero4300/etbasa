<?php
error_reporting(0);
header("Cache-Control: must-revalidate");
header("Expires: " . gmdate("D, d M Y H:i:s", time() + 60 * 60 * 24 * 30) . " GMT");
isset($_GET['unitID']) ? $unitID = $_GET['unitID'] : $unitID = '';
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';
include_once '../../php/dbconnect.php';
$consulta_padron = mysqli_query($con,"select distinct padron,placa,idruta from tblvehiculo where idgps='$unitID'
and  eliminado='1' and estado='1' order by padron asc");
$ret = mysqli_fetch_array($consulta_padron);
$padron = $ret['padron'];
$placa = $ret['placa'];
function cambiaf_a_mysql($fecha){return date("Y/m/d/H:i:s", strtotime($fecha));}
function cambiaf_a_normal($fecha){return date("d/m/Y H:i:s", strtotime($fecha));}
?>

<style type="text/css">
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Arial', sans-serif; /* Fuente más moderna */
    }
    #map-canvas {
        height: 100%;
        width: 100%;
    }
    #over_map {
        position: absolute;
        top: 10px; /* Posición ajustada */
        right: 10px; /* Posición ajustada */
        padding: 10px; /* Espacio interior para que se vea mejor */
        background-color: #fff; /* Fondo blanco para mejorar la legibilidad */
        box-shadow: 0 2px 6px rgba(0,0,0,.3); /* Sombra para darle profundidad */
        border-radius: 5px; /* Bordes redondeados */
        z-index: 99;
    }
    button {
        font-size: 14px;
        background: #4285F4; /* Color de botón más moderno */
        color: white;
        border: none;
        padding: 10px;
        border-radius: 3px; /* Bordes menos redondeados */
        cursor: pointer; /* Cursor para indicar que es clickeable */
        margin-right: 5px; /* Margen para separar los botones */
    }
    button:hover, button:focus {
        background: #357AE8; /* Cambio de color al pasar el mouse */
        outline: none; /* Remover el contorno al enfocar */
    }
    .rectangle {
        width: auto; /* Ancho automático */
        height: auto; /* Altura automática */
        padding: 15px; /* Más espacio interior */
        background: #303F9F;
        color: #FFFFFF;
        font-size: 14px; /* Tamaño de fuente más grande */
        border-radius: 3px; /* Bordes redondeados */
        box-shadow: 0 2px 6px rgba(0,0,0,.3); /* Sombra para darle profundidad */
        position: fixed;
        top: 10px; /* Posición ajustada */
        left: 10px; /* Posición ajustada */
    }

    .control-button {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .control-button i {
        margin-right: 5px;
    }
</style>

<script type="text/javascript" 	src="https://maps.googleapis.com/maps/api/js?key=AIzaSyArZ_8sgvoEYMsK-aWMsl_yVzrktawNo5k">
</script>
<script src="https://unpkg.com/travel-marker/dist/travel-marker.umd.js" > </script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script type="text/javascript">
  
var unitID='<?php echo $_GET['unitID'];?>';
var time='<?php echo $_GET['time'];?>';
var time2='<?php echo $_GET['time2'];?>';

//creo mi arreglo de test
var locationData=[];
var locationDataN=[];

function llenarArreglo(){
$.ajax({
  type: "GET",
  url: "../crud/recorrido/get_mapa.php?unitID=" + unitID + "&time=" + time + "&time2=" + time2,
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
  url: "../crud/recorrido/get_mapa.php?unitID=" + unitID + "&time=" + time + "&time2=" + time2,
  dataType: 'JSON',
  async: false,
  success: function(datos) {
    var dataJson = eval(datos);
    
        for (var i in dataJson) {
          var newData = []; 
          newData.push(dataJson[i].GPSPoint_lat);
          newData.push(dataJson[i].GPSPoint_lon);
          locationDataN.push(newData);
        }
      }
  })
}

llenarArreglo();

var map, line, marker;
var TravelMarker=travelMarker.TravelMarker;
speedMultiplier= 1; // speedMultiplier to control animation speed

function iniciar()
{
    var dato = google.maps;
    var inicio = new google.maps.LatLng(-12.0662, -76.9908),
    opciones = {center: inicio,zoom:14,mapTypeId: google.maps.MapTypeId.ROADMAP};
    map = new google.maps.Map(document.getElementById("map-canvas"), opciones);
    mockDirections();

}



function mockDirections() {

var locationArray=locationData.slice(0);
llenarArregloN();

    line = new google.maps.Polyline({
      strokeOpacity: 0.5,
      path: [],
      map: map
    });
    
    locationArray.forEach(l => this.line.getPath().push(l));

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
      title: 'Vehiculo',
      animation: google.maps.Animation.DROP,
      icon: {
        url: 'bus.png',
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

  function handleData() {
  //console.log("imprimiendo locationData");
  //console.log(locationData);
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
  document.getElementById('speed').innerHTML = 'Velocidad: ' + speedMultiplier + 'x';
  marker.setSpeedMultiplier(speedMultiplier)
}

// slow motion
function slow() {
  speedMultiplier/=2;
  document.getElementById('speed').innerHTML = 'Velocidad: ' + speedMultiplier + 'x';
  marker.setSpeedMultiplier(speedMultiplier)
}



</script>


<body onload="iniciar();">
    <div id="map-canvas"></div>
    <div id="over_map">
        <div class="rectangle">
            <?php
               echo "PADRON : " . $padron . "<br/>";
               echo "PLACA  : " . $placa. "<br/>";
               echo "DE     :".cambiaf_a_normal($_GET['time'])."<br/>";
               echo "HASTA  :".cambiaf_a_normal($_GET['time2'])."<br/>";
            ?>
        </div>
        <div class="controls">
            <!-- Botones actualizados con nuevo estilo CSS -->
            <button onclick="play()">Iniciar</button>
            <button onclick="pause()">Pausa</button>
            <button onclick="reset()">Resetear</button>
            <button onclick="next()">Siguiente</button>
            <button onclick="prev()">Anterior</button>
            <button onclick="fast()">Rápido</button>
            <span id="speed">Velocidad: 1x</span>
            <button onclick="slow()">Lento</button>
        </div>
    </div>
</body>

</div>
</body>
