<?php
session_start();
isset($_GET['unitID']) ? $unitID = $_GET['unitID'] : $unitID = '';
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';
function cambiaf_a_mysql($fecha)
{
    return date("Y/m/d/H:i:s", strtotime($fecha));
}
include_once '../php/dbconnect.php';

$consulta_padron = mysqli_query($con, "select distinct padron,placa,idruta,idgps from tblvehiculo where idgps like 
'%$unitID%' and  eliminado='1' and estado='1' 
and idruta in('24','25') order by padron asc");
$ret = mysqli_fetch_array($consulta_padron);
$padron = $ret['padron'];
$placa = $ret['placa'];
$idruta = $ret['idruta'];
$unitID = $ret['idgps'];


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Recorrido - Sistema de Monitoreo</title>
    
    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <!-- Leaflet MarkerCluster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.Default.css" />
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary-color: #1565c0;
            --secondary-color: #ff6f00;
            --success-color: #2e7d32;
            --warning-color: #f57c00;
            --danger-color: #c62828;
            --dark-color: #263238;
            --light-color: #eceff1;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        * {
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            overflow: hidden;
        }

        #mapid {
            width: 100%;
            height: 100%;
            position: relative;
            z-index: 1;
        }

        /* Header mejorado */
        .app-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: linear-gradient(135deg, var(--primary-color), #0d47a1);
            color: white;
            padding: 15px 20px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .app-header h5 {
            margin: 0;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .app-header .vehicle-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 0.9rem;
        }

        .vehicle-badge {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .vehicle-badge:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        /* Panel de control mejorado */
        #control-panel {
            position: absolute;
            top: 80px;
            left: 20px;
            z-index: 1000;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow);
            min-width: 280px;
            transition: all 0.3s ease;
            animation: slideInLeft 0.5s ease;
        }

        #control-panel:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        .control-section {
            margin-bottom: 20px;
        }

        .control-section h6 {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark-color);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .control-section h6 i {
            margin-right: 8px;
            color: var(--primary-color);
        }

        .control-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .control-btn {
            border-radius: 8px;
            text-transform: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 80px;
        }

        .control-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .control-btn i {
            margin-right: 5px;
            font-size: 18px;
        }

        .btn-play {
            background-color: var(--success-color) !important;
        }

        .btn-pause {
            background-color: var(--warning-color) !important;
        }

        .btn-reset {
            background-color: var(--danger-color) !important;
        }

        .btn-speed {
            background-color: var(--secondary-color) !important;
        }

        .btn-cluster {
            background-color: #7b1fa2 !important;
        }

        /* Indicador de progreso */
        .progress-container {
            margin-top: 15px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e0e0e0;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 4px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
            font-size: 0.8rem;
            color: #616161;
        }

        /* Panel de detalles mejorado */
        #point-details {
            position: absolute;
            top: 80px;
            right: 20px;
            z-index: 1000;
            width: 320px;
            max-height: calc(100vh - 120px);
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow);
            overflow-y: auto;
            transition: all 0.3s ease;
            animation: slideInRight 0.5s ease;
        }

        #point-details:hover {
            box-shadow: var(--shadow-hover);
        }

        #point-details::-webkit-scrollbar {
            width: 6px;
        }

        #point-details::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        #point-details::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        #point-details::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-color);
        }

        .details-header h6 {
            margin: 0;
            font-weight: 500;
            color: var(--dark-color);
        }

        .details-count {
            background-color: var(--primary-color);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .point-detail {
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
            background-color: #fafafa;
        }

        .point-detail:hover {
            transform: translateX(-5px);
            box-shadow: var(--shadow);
            background-color: white;
        }

        .point-detail.selected {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.2);
        }

        .point-detail p {
            margin: 4px 0;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
        }

        .point-detail p i {
            font-size: 16px;
            margin-right: 6px;
            color: #616161;
        }

        .point-detail p strong {
            color: var(--dark-color);
            margin-right: 5px;
        }

        .speed-indicator {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-left: 5px;
        }

        .speed-low {
            background-color: #c8e6c9;
            color: #2e7d32;
        }

        .speed-medium {
            background-color: #fff3cd;
            color: #f57c00;
        }

        .speed-high {
            background-color: #ffcdd2;
            color: #c62828;
        }

        /* Indicador de velocidad */
        .speed-display {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
            padding: 10px;
            background-color: var(--light-color);
            border-radius: 8px;
        }

        .speed-value {
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--primary-color);
            margin-left: 10px;
        }

        /* Animaciones */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-header {
                flex-direction: column;
                gap: 10px;
                padding: 10px;
            }

            .vehicle-info {
                font-size: 0.8rem;
            }

            #control-panel {
                top: 120px;
                left: 10px;
                right: 10px;
                min-width: auto;
            }

            #point-details {
                top: auto;
                bottom: 10px;
                right: 10px;
                left: 10px;
                width: auto;
                max-height: 40vh;
            }
        }

        /* Loading spinner */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.9);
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

        /* Tooltip personalizado */
        .custom-tooltip {
            position: absolute;
            background-color: var(--dark-color);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            z-index: 3000;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .custom-tooltip.active {
            opacity: 1;
        }

        .custom-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: var(--dark-color) transparent transparent transparent;
        }
    </style>
</head>

<body>
    <!-- Header mejorado -->
    <header class="app-header">
        <h5>
            <i class="material-icons" style="margin-right: 10px;">map</i>
            Mapa de Recorrido
        </h5>
        <div class="vehicle-info">
            <div class="vehicle-badge">
                <i class="material-icons tiny" style="margin-right: 5px;">directions_car</i>
                <span id="vehicle-placa"><?php echo $placa; ?></span>
            </div>
            <div class="vehicle-badge">
                <i class="material-icons tiny" style="margin-right: 5px;">assignment_ind</i>
                <span id="vehicle-padron"><?php echo $padron; ?></span>
            </div>
            <div class="vehicle-badge">
                <i class="material-icons tiny" style="margin-right: 5px;">gps_fixed</i>
                <span id="vehicle-unit"><?php echo $unitID; ?></span>
            </div>
        </div>
    </header>

    <!-- Panel de control mejorado -->
    <div id="control-panel">
        <div class="control-section">
            <h6><i class="material-icons">play_circle_filled</i>Control de Reproducción</h6>
            <div class="control-buttons">
                <button id="start" class="control-btn btn waves-effect waves-light btn-play">
                    <i class="material-icons">play_arrow</i>Iniciar
                </button>
                <button id="pause" class="control-btn btn waves-effect waves-light btn-pause">
                    <i class="material-icons">pause</i>Pausar
                </button>
                <button id="reset" class="control-btn btn waves-effect waves-light btn-reset">
                    <i class="material-icons">restore</i>Reiniciar
                </button>
            </div>
        </div>

        <div class="control-section">
            <h6><i class="material-icons">settings</i>Opciones de Visualización</h6>
            <div class="control-buttons">
                <button id="increaseSpeed" class="control-btn btn waves-effect waves-light btn-speed">
                    <i class="material-icons">speed</i>Velocidad
                </button>
                <button id="resetClustering" class="control-btn btn waves-effect waves-light btn-cluster">
                    <i class="material-icons">refresh</i>Agrupar
                </button>
            </div>
        </div>

        <div class="control-section">
            <h6><i class="material-icons">trending_up</i>Progreso de Recorrido</h6>
            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" id="progress-bar"></div>
                </div>
                <div class="progress-info">
                    <span id="current-point">Punto: 0</span>
                    <span id="total-points">Total: 0</span>
                </div>
            </div>
        </div>

        <div class="control-section">
            <h6><i class="material-icons">speed</i>Velocidad Actual</h6>
            <div class="speed-display">
                <i class="material-icons">directions_car</i>
                <span class="speed-value" id="current-speed">0 km/h</span>
            </div>
        </div>
    </div>

    <!-- Panel de detalles mejorado -->
    <div id="point-details">
        <div class="details-header">
            <h6>Detalles del Recorrido</h6>
            <span class="details-count" id="points-count">0 puntos</span>
        </div>
        <div id="points-container">
            <!-- Aquí se mostrarán los detalles de los puntos -->
        </div>
    </div>

    <!-- Overlay de carga -->
    <div class="loading-overlay" id="loading-overlay">
        <div class="spinner"></div>
    </div>

    <!-- Tooltip personalizado -->
    <div class="custom-tooltip" id="custom-tooltip"></div>

    <!-- Mapa -->
    <div id="mapid"></div>

    <!-- Materialize JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <!-- Leaflet MarkerCluster JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/leaflet.markercluster.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variables globales
            var unitID = '<?php echo $_GET['unitID']; ?>';
            var time = '<?php echo $_GET['time']; ?>';
            var time2 = '<?php echo $_GET['time2']; ?>';
            var placa = "<?php echo $placa; ?>";
            var padron = "<?php echo $padron; ?>";

            var latlngs = [];
            var dataPoints = [];
            var currentIndex = 0;
            var marker;
            var markers = L.markerClusterGroup();
            var playbackInterval;
            var isPlaying = false;
            var playbackSpeed = 1000;
            var map = L.map('mapid').setView([-12.08188, -77.01697], 13);
            var routePolyline;

            // Inicializar mapa
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Iconos personalizados para diferentes velocidades
            var vehicleIcons = {
                low: L.divIcon({
                    html: '<i class="material-icons" style="color: #2e7d32; font-size: 24px;">directions_car</i>',
                    iconSize: [24, 24],
                    className: 'vehicle-icon'
                }),
                medium: L.divIcon({
                    html: '<i class="material-icons" style="color: #f57c00; font-size: 24px;">directions_car</i>',
                    iconSize: [24, 24],
                    className: 'vehicle-icon'
                }),
                high: L.divIcon({
                    html: '<i class="material-icons" style="color: #c62828; font-size: 24px;">directions_car</i>',
                    iconSize: [24, 24],
                    className: 'vehicle-icon'
                }),
                current: L.divIcon({
                    html: '<i class="material-icons pulse" style="color: #1565c0; font-size: 28px;">directions_car</i>',
                    iconSize: [28, 28],
                    className: 'vehicle-icon-current'
                })
            };

            // Mostrar overlay de carga
            function showLoading() {
                document.getElementById('loading-overlay').classList.add('active');
            }

            // Ocultar overlay de carga
            function hideLoading() {
                document.getElementById('loading-overlay').classList.remove('active');
            }

            // Obtener clase de velocidad según el valor
            function getSpeedClass(speed) {
                if (speed < 30) return 'speed-low';
                if (speed < 60) return 'speed-medium';
                return 'speed-high';
            }

            // Obtener icono según la velocidad
            function getSpeedIcon(speed) {
                if (speed < 30) return vehicleIcons.low;
                if (speed < 60) return vehicleIcons.medium;
                return vehicleIcons.high;
            }

            // Actualizar indicador de progreso
            function updateProgress() {
                var progress = (currentIndex / latlngs.length) * 100;
                document.getElementById('progress-bar').style.width = progress + '%';
                document.getElementById('current-point').textContent = 'Punto: ' + currentIndex;
                document.getElementById('total-points').textContent = 'Total: ' + latlngs.length;
            }

            // Actualizar velocidad actual
            function updateCurrentSpeed(speed) {
                document.getElementById('current-speed').textContent = speed + ' km/h';
            }

            // Mostrar tooltip personalizado
            function showTooltip(element, text) {
                var tooltip = document.getElementById('custom-tooltip');
                var rect = element.getBoundingClientRect();
                
                tooltip.textContent = text;
                tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
                tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
                tooltip.classList.add('active');
            }

            // Ocultar tooltip personalizado
            function hideTooltip() {
                document.getElementById('custom-tooltip').classList.remove('active');
            }

            // Cargar datos de forma asíncrona
            async function fetchData() {
                showLoading();
                try {
                    const response = await fetch(`../crud/recorrido/get_mapa.php?unitID=${unitID}&time=${encodeURIComponent(time)}&time2=${encodeURIComponent(time2)}`);
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    dataPoints = await response.json();
                    
                    if (dataPoints.length === 0) {
                        M.toast({html: 'No se encontraron datos para el período seleccionado', classes: 'orange'});
                        hideLoading();
                        return;
                    }
                    
                    processData(dataPoints);
                    updatePointDetails(dataPoints);
                    updateProgress();
                    
                    M.toast({html: `Se cargaron ${dataPoints.length} puntos del recorrido`, classes: 'green'});
                } catch (error) {
                    console.error('Error al cargar los datos:', error);
                    M.toast({html: 'Error al cargar los datos del recorrido', classes: 'red'});
                } finally {
                    hideLoading();
                }
            }

            // Procesar datos y crear marcadores
            function processData(dataPoints) {
                // Limpiar datos anteriores
                latlngs = [];
                markers.clearLayers();
                
                if (routePolyline) {
                    map.removeLayer(routePolyline);
                }

                // Crear array de coordenadas y marcadores
                dataPoints.forEach(function(point, index) {
                    var latlng = [point.GPSPoint_lat, point.GPSPoint_lon];
                    latlngs.push(latlng);
                    
                    var leafletMarker = L.marker(latlng, {
                        icon: getSpeedIcon(point.Speed)
                    });
                    
                    // Popup mejorado con información detallada
                    var popupContent = `
                        <div style="min-width: 200px;">
                            <h6 style="margin: 0; color: #1565c0;">Punto ${index + 1}</h6>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">calendar_today</i> <strong>Fecha:</strong> ${point.Timestamp_date}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">access_time</i> <strong>Hora:</strong> ${point.Timestamp_time}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">directions_car</i> <strong>Placa:</strong> ${placa}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">assignment_ind</i> <strong>Padrón:</strong> ${padron}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">speed</i> <strong>Velocidad:</strong> <span class="${getSpeedClass(point.Speed)}">${point.Speed} km/h</span></p>
                        </div>
                    `;
                    
                    leafletMarker.bindPopup(popupContent);
                    markers.addLayer(leafletMarker);
                });

                // Agregar marcadores al mapa
                map.addLayer(markers);
                
                // Crear polyline con estilo mejorado
                routePolyline = L.polyline(latlngs, {
                    color: '#1565c0',
                    weight: 4,
                    opacity: 0.7,
                    smoothFactor: 1
                }).addTo(map);
                
                // Ajustar vista del mapa
                map.fitBounds(routePolyline.getBounds(), { padding: [50, 50] });
            }

            // Actualizar panel de detalles
            function updatePointDetails(dataPoints) {
                var container = document.getElementById('points-container');
                var detailsHtml = '';
                
                dataPoints.forEach(function(point, index) {
                    var speedClass = getSpeedClass(point.Speed);
                    detailsHtml += `
                        <div class='point-detail animate__animated animate__fadeIn' data-point-index='${index}' style='animation-delay: ${index * 0.02}s'>
                            <p><i class="material-icons">calendar_today</i> <strong>Fecha:</strong> ${point.Timestamp_date}</p>
                            <p><i class="material-icons">access_time</i> <strong>Hora:</strong> ${point.Timestamp_time}</p>
                            <p><i class="material-icons">directions_car</i> <strong>Placa:</strong> ${placa}</p>
                            <p><i class="material-icons">assignment_ind</i> <strong>Padrón:</strong> ${padron}</p>
                            <p><i class="material-icons">speed</i> <strong>Velocidad:</strong> ${point.Speed} km/h <span class='speed-indicator ${speedClass}'>${speedClass === 'speed-low' ? 'Baja' : speedClass === 'speed-medium' ? 'Media' : 'Alta'}</span></p>
                        </div>
                    `;
                });
                
                container.innerHTML = detailsHtml;
                document.getElementById('points-count').textContent = dataPoints.length + ' puntos';

                // Agregar manejadores de eventos
                document.querySelectorAll('.point-detail').forEach(function(element) {
                    element.addEventListener('click', function() {
                        // Remover selección anterior
                        document.querySelectorAll('.point-detail').forEach(function(el) {
                            el.classList.remove('selected');
                        });
                        
                        // Agregar selección actual
                        this.classList.add('selected');
                        var index = parseInt(this.getAttribute('data-point-index'));
                        highlightMarker(index);
                        currentIndex = index;
                        updateProgress();
                        updateCurrentSpeed(dataPoints[index].Speed);
                    });
                    
                    // Añadir tooltips
                    element.addEventListener('mouseenter', function() {
                        showTooltip(this, 'Haz clic para centrar en este punto');
                    });
                    
                    element.addEventListener('mouseleave', hideTooltip);
                });
            }

            // Actualizar marcador durante la reproducción
            function updateMarker() {
                if (currentIndex < latlngs.length) {
                    var currentPoint = dataPoints[currentIndex];
                    
                    if (!marker) {
                        marker = L.marker(latlngs[currentIndex], {
                            icon: vehicleIcons.current
                        }).addTo(map);
                    } else {
                        marker.setLatLng(latlngs[currentIndex]);
                    }
                    
                    // Actualizar popup con información actual
                    var popupContent = `
                        <div style="min-width: 200px;">
                            <h6 style="margin: 0; color: #1565c0;">Reproduciendo - Punto ${currentIndex + 1}</h6>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">calendar_today</i> <strong>Fecha:</strong> ${currentPoint.Timestamp_date}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">access_time</i> <strong>Hora:</strong> ${currentPoint.Timestamp_time}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">directions_car</i> <strong>Placa:</strong> ${placa}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">assignment_ind</i> <strong>Padrón:</strong> ${padron}</p>
                            <p style="margin: 5px 0;"><i class="material-icons tiny">speed</i> <strong>Velocidad:</strong> <span class="${getSpeedClass(currentPoint.Speed)}">${currentPoint.Speed} km/h</span></p>
                        </div>
                    `;
                    
                    marker.bindPopup(popupContent).openPopup();
                    
                    // Actualizar UI
                    updateProgress();
                    updateCurrentSpeed(currentPoint.Speed);
                    
                    // Resaltar punto actual en la lista
                    document.querySelectorAll('.point-detail').forEach(function(el) {
                        el.classList.remove('selected');
                    });
                    document.querySelector(`[data-point-index="${currentIndex}"]`).classList.add('selected');
                    
                    // Desplazar lista para mantener visible el punto actual
                    var currentElement = document.querySelector(`[data-point-index="${currentIndex}"]`);
                    if (currentElement) {
                        currentElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    
                    currentIndex++;
                } else {
                    stopPlayback();
                    M.toast({html: 'Reproducción finalizada', classes: 'blue'});
                }
            }

            // Funciones de control de reproducción
            function startPlayback() {
                if (!isPlaying && latlngs.length > 0) {
                    playbackInterval = setInterval(updateMarker, playbackSpeed);
                    isPlaying = true;
                    M.toast({html: 'Reproducción iniciada', classes: 'green'});
                } else if (latlngs.length === 0) {
                    M.toast({html: 'No hay datos para reproducir', classes: 'orange'});
                }
            }

            function stopPlayback() {
                clearInterval(playbackInterval);
                isPlaying = false;
            }

            // Event listeners para botones de control
            document.getElementById('start').addEventListener('click', startPlayback);
            
            document.getElementById('pause').addEventListener('click', function() {
                stopPlayback();
                M.toast({html: 'Reproducción pausada', classes: 'yellow'});
            });
            
            document.getElementById('reset').addEventListener('click', function() {
                stopPlayback();
                currentIndex = 0;
                updateMarker();
                updateProgress();
                M.toast({html: 'Reproducción reiniciada', classes: 'blue'});
            });
            
            document.getElementById('increaseSpeed').addEventListener('click', function() {
                if (playbackSpeed > 100) {
                    playbackSpeed /= 2;
                    if (isPlaying) {
                        clearInterval(playbackInterval);
                        playbackInterval = setInterval(updateMarker, playbackSpeed);
                    }
                    M.toast({html: `Velocidad de reproducción: ${1000/playbackSpeed}x`, classes: 'purple'});
                } else {
                    M.toast({html: 'Velocidad máxima alcanzada', classes: 'orange'});
                }
            });
            
            document.getElementById('resetClustering').addEventListener('click', function() {
                // Eliminar todos los marcadores del mapa
                markers.eachLayer(function(marker) {
                    map.removeLayer(marker);
                });
                
                // Volver a agregar la capa de clustering al mapa
                map.addLayer(markers);
                M.toast({html: 'Agrupamiento de marcadores reiniciado', classes: 'teal'});
            });

            // Función para resaltar marcador específico
            function highlightMarker(index) {
                if (index < dataPoints.length) {
                    var selectedDataPoint = dataPoints[index];
                    var selectedLatLng = L.latLng(selectedDataPoint.GPSPoint_lat, selectedDataPoint.GPSPoint_lon);
                    
                    // Desactivar clustering y mostrar marcadores individualmente
                    map.removeLayer(markers);
                    markers.eachLayer(function(marker) {
                        marker.addTo(map);
                    });
                    
                    // Buscar y centrar en el marcador correspondiente
                    markers.eachLayer(function(marker) {
                        if (marker.getLatLng().equals(selectedLatLng)) {
                            map.setView(marker.getLatLng(), 17);
                            marker.openPopup();
                        }
                    });
                }
            }

            // Inicialización
            M.AutoInit(); // Inicializar componentes de Materialize
            
            // Cargar datos al iniciar
            fetchData();
            
            // Añadir tooltips a los botones de control
            document.querySelectorAll('.control-btn').forEach(function(btn) {
                btn.addEventListener('mouseenter', function() {
                    var text = '';
                    if (this.id === 'start') text = 'Iniciar reproducción del recorrido';
                    else if (this.id === 'pause') text = 'Pausar reproducción';
                    else if (this.id === 'reset') text = 'Reiniciar reproducción';
                    else if (this.id === 'increaseSpeed') text = 'Aumentar velocidad de reproducción';
                    else if (this.id === 'resetClustering') text = 'Reiniciar agrupamiento de marcadores';
                    
                    showTooltip(this, text);
                });
                
                btn.addEventListener('mouseleave', hideTooltip);
            });
        });
    </script>

</body>

</html>