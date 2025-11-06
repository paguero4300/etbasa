<?php
session_start();
include_once 'php/dbconnect.php';
$latitud = $_GET['lat'] ?? '0';
$longitud = $_GET['lng'] ?? '0';
$padron = $_GET['padron'] ?? 'Desconocido';
$fecha_alert = $_GET['fecha'];

// Crear un objeto DateTime a partir de la cadena de fecha
$fecha = new DateTime($fecha_alert);

// Restar y sumar 5 minutos
$fechaMenosDiezMinutos = clone $fecha;
$fechaMenosDiezMinutos->modify('-5 minutes');

$fechaMasDiezMinutos = clone $fecha;
$fechaMasDiezMinutos->modify('+5 minutes');

// Formatear las fechas para su uso posterior
$time = cambiaf_a_mysql($fechaMenosDiezMinutos->format('Y-m-d H:i:s'));
$time2 = cambiaf_a_mysql($fechaMasDiezMinutos->format('Y-m-d H:i:s'));

$idruta = $_SESSION['idruta'];
$consulta_padron = mysqli_query($con, "select distinct padron,placa,idruta,idgps from tblvehiculo where padron like '%$padron%' and eliminado='1' and estado='1' 
and idruta in('24','25') order by padron asc");
$ret = mysqli_fetch_array($consulta_padron);
$padron = $ret['padron'];
$placa = $ret['placa'];
$idruta = $ret['idruta'];
$unitID = $ret['idgps'];

function cambiaf_a_mysql($fecha)
{
  return date("Y/m/d/H:i:s", strtotime($fecha));
}

function obtenerPuntosRuta($con, $idruta, $sentido)
{
  $consulta = mysqli_query($con, "SELECT * FROM tblrecorrido WHERE idruta='$idruta' and sentido='$sentido'");
  $puntos = [];
  while ($fila = mysqli_fetch_assoc($consulta)) {
    if (is_numeric($fila['latitud']) && is_numeric($fila['longitud'])) {
      $puntos[] = ['lat' => floatval($fila['latitud']), 'lng' => floatval($fila['longitud'])];
    }
  }
  return $puntos;
}

$puntosIda = obtenerPuntosRuta($con, $idruta, '1');
$puntosVuelta = obtenerPuntosRuta($con, $idruta, '2');
?>

<!DOCTYPE html>
<html style="height:100%;">

<head>
  <meta charset="UTF-8">
  <title>Mapa de Alerta - Sistema de Monitoreo</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAK9rvhahXGmNQs9KQs-gbx4etmqSiAewo"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary-color: #3b82f6;
      --secondary-color: #ef4444;
      --success-color: #10b981;
      --warning-color: #f59e0b;
      --dark-color: #1f2937;
      --light-color: #f9fafb;
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    body,
    html {
      height: 100%;
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: var(--light-color);
    }

    #map {
      height: 100%;
      width: 100%;
      position: relative;
      z-index: 1;
    }

    .info-panel {
      background: white;
      padding: 1.5rem;
      border-radius: 16px;
      box-shadow: var(--shadow-xl);
      position: absolute;
      top: 1rem;
      left: 1rem;
      z-index: 1000;
      min-width: 320px;
      max-width: 380px;
      border: 1px solid rgba(229, 231, 235, 0.8);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      transform: translateY(0);
    }

    .info-panel:hover {
      transform: translateY(-2px);
      box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.15), 0 15px 15px -5px rgba(0, 0, 0, 0.08);
    }

    .panel-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--light-color);
    }

    .panel-title {
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--dark-color);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .alert-badge {
      background: linear-gradient(135deg, var(--secondary-color), #dc2626);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.25rem;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.8; }
    }

    .info-item {
      display: flex;
      align-items: center;
      padding: 0.75rem;
      margin: 0.5rem 0;
      background: var(--light-color);
      border-radius: 12px;
      transition: all 0.2s ease;
      border: 1px solid transparent;
    }

    .info-item:hover {
      background: white;
      border-color: var(--primary-color);
      transform: translateX(4px);
    }

    .info-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--primary-color);
      color: white;
      border-radius: 10px;
      margin-right: 1rem;
      font-size: 1rem;
    }

    .info-content {
      flex: 1;
    }

    .info-label {
      font-size: 0.75rem;
      color: #6b7280;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .info-value {
      font-size: 1rem;
      color: var(--dark-color);
      font-weight: 600;
      margin-top: 0.125rem;
    }

    .legend {
      background: white;
      padding: 1.5rem;
      border-radius: 16px;
      box-shadow: var(--shadow-xl);
      position: absolute;
      bottom: 1rem;
      right: 1rem;
      z-index: 1000;
      border: 1px solid rgba(229, 231, 235, 0.8);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }

    .legend:hover {
      transform: translateY(-2px);
      box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.15), 0 15px 15px -5px rgba(0, 0, 0, 0.08);
    }

    .legend-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--dark-color);
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .legend-item {
      display: flex;
      align-items: center;
      margin: 0.75rem 0;
      padding: 0.5rem;
      border-radius: 8px;
      transition: all 0.2s ease;
    }

    .legend-item:hover {
      background: var(--light-color);
      transform: translateX(4px);
    }

    .legend-color {
      width: 24px;
      height: 8px;
      margin-right: 12px;
      border-radius: 4px;
      box-shadow: var(--shadow-sm);
      position: relative;
      overflow: hidden;
    }

    .legend-color::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    .legend-text {
      font-size: 0.875rem;
      color: var(--dark-color);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .custom-info-window {
      padding: 1rem;
      background: white;
      border-radius: 12px;
      box-shadow: var(--shadow-lg);
      max-width: 300px;
      border: 1px solid rgba(229, 231, 235, 0.8);
    }

    .info-window-title {
      font-weight: 600;
      color: var(--dark-color);
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .info-window-item {
      display: flex;
      align-items: center;
      margin: 0.5rem 0;
      font-size: 0.875rem;
      color: #4b5563;
    }

    .info-window-icon {
      width: 24px;
      color: var(--primary-color);
      margin-right: 0.5rem;
    }

    .controls-panel {
      position: absolute;
      top: 1rem;
      right: 1rem;
      z-index: 1000;
      display: flex;
      gap: 0.5rem;
    }

    .control-btn {
      background: white;
      border: none;
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-md);
      cursor: pointer;
      transition: all 0.2s ease;
      color: var(--dark-color);
      font-size: 1.25rem;
    }

    .control-btn:hover {
      background: var(--primary-color);
      color: white;
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .control-btn.active {
      background: var(--primary-color);
      color: white;
    }

    .loading-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.9);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 2000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .loading-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .spinner {
      width: 50px;
      height: 50px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid var(--primary-color);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .toast {
      position: fixed;
      bottom: 2rem;
      left: 50%;
      transform: translateX(-50%) translateY(100px);
      background: var(--dark-color);
      color: white;
      padding: 1rem 1.5rem;
      border-radius: 12px;
      box-shadow: var(--shadow-xl);
      z-index: 3000;
      opacity: 0;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .toast.show {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
    }

    .toast.success {
      background: var(--success-color);
    }

    .toast.error {
      background: var(--secondary-color);
    }

    .toast.warning {
      background: var(--warning-color);
    }
  </style>
</head>

<body>
  <!-- Overlay de carga -->
  <div class="loading-overlay" id="loading-overlay">
    <div class="spinner"></div>
  </div>

  <!-- Toast de notificaciones -->
  <div class="toast" id="toast">
    <i class="fas fa-check-circle"></i>
    <span id="toast-message">Mensaje</span>
  </div>

  <!-- Panel de Controles -->
  <div class="controls-panel">
    <button class="control-btn" id="toggle-routes" title="Mostrar/Ocultar Rutas">
      <i class="fas fa-route"></i>
    </button>
    <button class="control-btn" id="toggle-alert" title="Centrar en Alerta">
      <i class="fas fa-exclamation-triangle"></i>
    </button>
    <button class="control-btn" id="toggle-fullscreen" title="Pantalla Completa">
      <i class="fas fa-expand"></i>
    </button>
  </div>

  <!-- Panel de Información -->
  <div class="info-panel">
    <div class="panel-header">
      <div class="panel-title">
        <i class="fas fa-bus" style="color: var(--primary-color);"></i>
        Información de la Unidad
      </div>
      <div class="alert-badge">
        <i class="fas fa-exclamation-triangle"></i>
        ALERTA ACTIVA
      </div>
    </div>
    
    <div class="info-item">
      <div class="info-icon">
        <i class="fas fa-id-card"></i>
      </div>
      <div class="info-content">
        <div class="info-label">Padrón</div>
        <div class="info-value"><?php echo $padron; ?></div>
      </div>
    </div>
    
    <div class="info-item">
      <div class="info-icon" style="background: var(--success-color);">
        <i class="fas fa-car"></i>
      </div>
      <div class="info-content">
        <div class="info-label">Placa</div>
        <div class="info-value"><?php echo $placa; ?></div>
      </div>
    </div>
    
    <div class="info-item">
      <div class="info-icon" style="background: var(--warning-color);">
        <i class="fas fa-calendar"></i>
      </div>
      <div class="info-content">
        <div class="info-label">Fecha y Hora</div>
        <div class="info-value"><?php echo $fecha_alert; ?></div>
      </div>
    </div>
    
    <div class="info-item">
      <div class="info-icon" style="background: var(--secondary-color);">
        <i class="fas fa-map-marker-alt"></i>
      </div>
      <div class="info-content">
        <div class="info-label">Ubicación</div>
        <div class="info-value"><?php echo $latitud; ?>, <?php echo $longitud; ?></div>
      </div>
    </div>
  </div>

  <!-- Leyenda -->
  <div class="legend">
    <div class="legend-title">
      <i class="fas fa-map-signs" style="color: var(--primary-color);"></i>
      Leyenda de Rutas
    </div>
    <div class="legend-item">
      <div class="legend-color" style="background: #FF4B4B;"></div>
      <div class="legend-text">
        Ruta de Ida
        <i class="fas fa-arrow-right" style="color: #9ca3af; font-size: 0.75rem;"></i>
      </div>
    </div>
    <div class="legend-item">
      <div class="legend-color" style="background: #4B6BFF;"></div>
      <div class="legend-text">
        Ruta de Vuelta
        <i class="fas fa-arrow-left" style="color: #9ca3af; font-size: 0.75rem;"></i>
      </div>
    </div>
    <div class="legend-item">
      <div class="legend-color" style="background: #000000;"></div>
      <div class="legend-text">
        Recorrido Actual
        <i class="fas fa-bus" style="color: #9ca3af; font-size: 0.75rem;"></i>
      </div>
    </div>
    <div class="legend-item">
      <div class="legend-color" style="background: #FF0000; border-radius: 50%; height: 24px; width: 24px;"></div>
      <div class="legend-text">
        Ubicación de Alerta
        <i class="fas fa-exclamation-triangle" style="color: #9ca3af; font-size: 0.75rem;"></i>
      </div>
    </div>
  </div>

  <!-- Mapa -->
  <div id="map"></div>

  <script>
    // Variables globales
    var map;
    var alertaMarker;
    var routesVisible = true;
    var alertaInfowindow;
    var allMarkers = [];
    var allPolylines = [];

    // Función para mostrar notificaciones toast
    function showToast(message, type = 'success') {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toast-message');
      
      toast.className = 'toast ' + type;
      toastMessage.textContent = message;
      
      // Actualizar icono según el tipo
      const icon = toast.querySelector('i');
      icon.className = type === 'success' ? 'fas fa-check-circle' :
                   type === 'error' ? 'fas fa-exclamation-circle' :
                   'fas fa-info-circle';
      
      toast.classList.add('show');
      
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }

    // Función para mostrar/ocultar overlay de carga
    function toggleLoading(show) {
      const overlay = document.getElementById('loading-overlay');
      if (show) {
        overlay.classList.add('active');
      } else {
        overlay.classList.remove('active');
      }
    }

    // Función para alternar pantalla completa
    function toggleFullscreen() {
      const btn = document.getElementById('toggle-fullscreen');
      const icon = btn.querySelector('i');
      
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
        icon.className = 'fas fa-compress';
        btn.title = 'Salir de Pantalla Completa';
        showToast('Pantalla completa activada', 'success');
      } else {
        document.exitFullscreen();
        icon.className = 'fas fa-expand';
        btn.title = 'Pantalla Completa';
        showToast('Pantalla completa desactivada', 'success');
      }
    }

    // Función para centrar en la alerta
    function centerOnAlert() {
      if (alertaMarker && map) {
        map.setCenter(alertaMarker.getPosition());
        map.setZoom(17);
        
        // Abrir ventana de información de la alerta
        if (alertaInfowindow) {
          alertaInfowindow.open(map, alertaMarker);
        }
        
        // Animación de rebote temporal
        alertaMarker.setAnimation(google.maps.Animation.BOUNCE);
        setTimeout(() => {
          alertaMarker.setAnimation(null);
        }, 2000);
        
        showToast('Centrado en la ubicación de la alerta', 'success');
      }
    }

    // Función para mostrar/ocultar rutas
    function toggleRoutes() {
      const btn = document.getElementById('toggle-routes');
      const icon = btn.querySelector('i');
      
      routesVisible = !routesVisible;
      
      allPolylines.forEach(polyline => {
        polyline.setVisible(routesVisible);
      });
      
      if (routesVisible) {
        btn.classList.add('active');
        icon.className = 'fas fa-route';
        btn.title = 'Ocultar Rutas';
        showToast('Rutas visibles', 'success');
      } else {
        btn.classList.remove('active');
        icon.className = 'fas fa-route';
        btn.title = 'Mostrar Rutas';
        showToast('Rutas ocultas', 'success');
      }
    }

    function initMap() {
      // Mostrar overlay de carga
      toggleLoading(true);
      
      var mapOptions = {
        center: new google.maps.LatLng(<?php echo $latitud; ?>, <?php echo $longitud; ?>),
        zoom: 15,
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        styles: [{
          "featureType": "poi",
          "elementType": "labels",
          "stylers": [{
            "visibility": "off"
          }]
        }],
        gestureHandling: 'cooperative',
        zoomControl: true,
        mapTypeControl: false,
        scaleControl: true,
        streetViewControl: false,
        rotateControl: false,
        fullscreenControl: false
      };

      map = new google.maps.Map(document.getElementById('map'), mapOptions);

      function dibujarRuta(puntos, color, tipo) {
        if (puntos.length === 0) return;
        
        var lineSymbol = {
          path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
          scale: 3,
          strokeColor: color
        };

        var ruta = new google.maps.Polyline({
          path: puntos.filter(p => !isNaN(p.lat) && !isNaN(p.lng)),
          geodesic: true,
          strokeColor: color,
          strokeOpacity: 0.8,
          strokeWeight: 4,
          icons: [{
            icon: lineSymbol,
            offset: '50%',
            repeat: '150px'
          }],
          zIndex: tipo === 'ida' ? 1 : 2
        });

        // Guardar referencia para poder mostrar/ocultar
        allPolylines.push(ruta);

        // Hover effect mejorado
        google.maps.event.addListener(ruta, 'mouseover', function() {
          this.setOptions({
            strokeWeight: 6,
            strokeOpacity: 1
          });
        });

        google.maps.event.addListener(ruta, 'mouseout', function() {
          this.setOptions({
            strokeWeight: 4,
            strokeOpacity: 0.8
          });
        });

        ruta.setMap(map);

        // Marcadores inicio-fin mejorados
        if (puntos.length > 0) {
          var startIcon = {
            path: google.maps.SymbolPath.CIRCLE,
            scale: 10,
            fillColor: color,
            fillOpacity: 1,
            strokeColor: '#FFFFFF',
            strokeWeight: 3
          };

          var startMarker = new google.maps.Marker({
            position: puntos[0],
            map: map,
            icon: startIcon,
            title: tipo === 'ida' ? 'Inicio Ruta Ida' : 'Inicio Ruta Vuelta',
            zIndex: 100
          });

          var endMarker = new google.maps.Marker({
            position: puntos[puntos.length - 1],
            map: map,
            icon: startIcon,
            title: tipo === 'ida' ? 'Fin Ruta Ida' : 'Fin Ruta Vuelta',
            zIndex: 100
          });

          allMarkers.push(startMarker, endMarker);
        }
      }

      var puntosIda = <?php echo json_encode($puntosIda); ?>;
      var puntosVuelta = <?php echo json_encode($puntosVuelta); ?>;

      dibujarRuta(puntosIda, '#FF4B4B', 'ida');
      dibujarRuta(puntosVuelta, '#4B6BFF', 'vuelta');

      function dibujarRecorridoUnidad(unitID, time, time2) {
        toggleLoading(true);
        
        fetch(`crud/recorrido/get_mapa.php?unitID=${unitID}&time=${encodeURIComponent(time)}&time2=${encodeURIComponent(time2)}`)
          .then(response => {
            if (!response.ok) {
              throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
          })
          .then(data => {
            if (data.length === 0) {
              showToast('No se encontraron datos del recorrido', 'warning');
              toggleLoading(false);
              return;
            }

            var recorrido = [];
            var bounds = new google.maps.LatLngBounds();
            
            data.forEach(function(point, index) {
              var punto = new google.maps.LatLng(point.GPSPoint_lat, point.GPSPoint_lon);
              recorrido.push(punto);
              bounds.extend(punto);

              // Icono personalizado según velocidad
              var iconColor = point.Speed > 60 ? '#ef4444' :
                            point.Speed > 30 ? '#f59e0b' : '#10b981';
              
              var marker = new google.maps.Marker({
                position: punto,
                map: map,
                icon: {
                  path: google.maps.SymbolPath.CIRCLE,
                  scale: 6,
                  fillColor: iconColor,
                  fillOpacity: 0.8,
                  strokeWeight: 2,
                  strokeColor: "#FFFFFF"
                },
                title: `Velocidad: ${point.Speed} km/h`,
                zIndex: 50
              });

              var contentString = `
                <div class="custom-info-window">
                  <div class="info-window-title">
                    <i class="fas fa-map-marker-alt info-window-icon"></i>
                    Punto ${index + 1} del Recorrido
                  </div>
                  <div class="info-window-item">
                    <i class="fas fa-calendar info-window-icon"></i>
                    <strong>Fecha:</strong> ${point.Timestamp_date}
                  </div>
                  <div class="info-window-item">
                    <i class="fas fa-clock info-window-icon"></i>
                    <strong>Hora:</strong> ${point.Timestamp_time}
                  </div>
                  <div class="info-window-item">
                    <i class="fas fa-tachometer-alt info-window-icon"></i>
                    <strong>Velocidad:</strong>
                    <span style="color: ${iconColor}; font-weight: 600;">${point.Speed} km/h</span>
                  </div>
                  <div class="info-window-item">
                    <i class="fas fa-map-marker-alt info-window-icon"></i>
                    <strong>Ubicación:</strong> ${point.GPSPoint || 'N/A'}
                  </div>
                </div>
              `;

              var infowindow = new google.maps.InfoWindow({
                content: contentString
              });

              marker.addListener('click', function() {
                // Cerrar otras ventanas de información
                allMarkers.forEach(m => {
                  if (m.infowindow) {
                    m.infowindow.close();
                  }
                });
                
                infowindow.open(map, marker);
                marker.infowindow = infowindow;
              });

              allMarkers.push(marker);
            });

            var lineaRecorrido = new google.maps.Polyline({
              path: recorrido,
              geodesic: true,
              strokeColor: '#000000',
              strokeOpacity: 0.8,
              strokeWeight: 3,
              zIndex: 5
            });
            
            lineaRecorrido.setMap(map);
            allPolylines.push(lineaRecorrido);

            // Ajustar vista para incluir todos los puntos
            if (recorrido.length > 0) {
              map.fitBounds(bounds, { padding: [50, 50] });
            }

            showToast(`Se cargaron ${data.length} puntos del recorrido`, 'success');
          })
          .catch(error => {
            console.error('Error al cargar los datos:', error);
            showToast('Error al cargar los datos del recorrido', 'error');
          })
          .finally(() => {
            toggleLoading(false);
          });
      }

      // Crear marcador de alerta mejorado
      var alertaLatLng = new google.maps.LatLng(<?php echo $latitud; ?>, <?php echo $longitud; ?>);
      
      var alertaIcon = {
        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
          <svg width="48" height="48" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%">
                <feDropShadow dx="0" dy="2" stdDeviation="3" flood-opacity="0.3"/>
              </filter>
            </defs>
            <circle cx="24" cy="24" r="20" fill="#ef4444" stroke="#ffffff" stroke-width="3" filter="url(#shadow)"/>
            <path d="M24 10 L24 24 L32 32" stroke="#ffffff" stroke-width="3" fill="none" stroke-linecap="round"/>
            <circle cx="24" cy="24" r="4" fill="#ffffff"/>
            <circle cx="24" cy="24" r="8" fill="none" stroke="#ffffff" stroke-width="2" opacity="0.5"/>
          </svg>
        `),
        scaledSize: new google.maps.Size(48, 48),
        anchor: new google.maps.Point(24, 24)
      };
      
      alertaMarker = new google.maps.Marker({
        position: alertaLatLng,
        map: map,
        icon: alertaIcon,
        title: 'Ubicación de la Alerta',
        zIndex: 1000,
        animation: google.maps.Animation.BOUNCE
      });
      
      // Detener la animación después de 3 segundos
      setTimeout(function() {
        alertaMarker.setAnimation(null);
      }, 3000);
      
      var alertaContentString = `
        <div class="custom-info-window">
          <div class="info-window-title">
            <i class="fas fa-exclamation-triangle info-window-icon" style="color: #ef4444;"></i>
            DETALLES DE LA ALERTA
          </div>
          <div class="info-window-item">
            <i class="fas fa-id-card info-window-icon"></i>
            <strong>Padrón:</strong> <?php echo $padron; ?>
          </div>
          <div class="info-window-item">
            <i class="fas fa-car info-window-icon"></i>
            <strong>Placa:</strong> <?php echo $placa; ?>
          </div>
          <div class="info-window-item">
            <i class="fas fa-calendar info-window-icon"></i>
            <strong>Fecha y Hora:</strong> <?php echo $fecha_alert; ?>
          </div>
          <div class="info-window-item">
            <i class="fas fa-map-marker-alt info-window-icon"></i>
            <strong>Coordenadas:</strong> <?php echo $latitud; ?>, <?php echo $longitud; ?>
          </div>
        </div>
      `;
      
      alertaInfowindow = new google.maps.InfoWindow({
        content: alertaContentString
      });
      
      alertaMarker.addListener('click', function() {
        alertaInfowindow.open(map, alertaMarker);
      });
      
      // Abrir automáticamente la ventana de información de la alerta
      setTimeout(() => {
        alertaInfowindow.open(map, alertaMarker);
      }, 1000);

      // Inicializar controles
      document.getElementById('toggle-routes').addEventListener('click', toggleRoutes);
      document.getElementById('toggle-alert').addEventListener('click', centerOnAlert);
      document.getElementById('toggle-fullscreen').addEventListener('click', toggleFullscreen);

      // Marcar botón de rutas como activo inicialmente
      document.getElementById('toggle-routes').classList.add('active');

      // Cargar datos del recorrido
      dibujarRecorridoUnidad('<?php echo $unitID; ?>', '<?php echo $time; ?>', '<?php echo $time2; ?>');
    }

    // Manejar cambios de pantalla completa
    document.addEventListener('fullscreenchange', () => {
      const btn = document.getElementById('toggle-fullscreen');
      const icon = btn.querySelector('i');
      
      if (!document.fullscreenElement) {
        icon.className = 'fas fa-expand';
        btn.title = 'Pantalla Completa';
      }
    });

    google.maps.event.addDomListener(window, 'load', initMap);
  </script>
</body>

</html>