<?php
$latitude = $_GET["latitud"];
$longitude = $_GET["longitud"];;
?> 

<!DOCTYPE html>
<html>
  <head>


    <style>
html, body { height:100%; width:100%;}
    
      #map {
       width:100%;
    height:100%;
    position: absolute;
    top: 0px;
    left: 0px;
       }
    </style>
  </head>
  <body>
    <div id="map"></div>
    <script>
// Initialize and add the map
function initMap() {
  // The location of Uluru
  var uluru = {lat:<?php echo $latitude; ?>, lng:<?php echo $longitude; ?>};
  // The map, centered at Uluru
  var map = new google.maps.Map(
      document.getElementById('map'), {zoom: 25, center: uluru});
  // The marker, positioned at Uluru
  var marker = new google.maps.Marker({position: uluru, map: map});
}
    </script>
    <!--Load the API from the specified URL
    * The async attribute allows the browser to render the page while the API loads
    * The key parameter will contain your own API key (which is not needed for this tutorial)
    * The callback parameter executes the initMap() function
    -->
    <script defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAd2ACuvmv2cSmbyjKbLQKVdZRGuGCfw6o&callback=initMap">
    </script>
  </body>
</html>
