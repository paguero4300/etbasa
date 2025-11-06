<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ajusta la ruta a tu archivo de conexión
include_once 'php/dbconnect.php';

function cambiaf_a_mysql($fecha)
{
    return date("Y-m-d H:i:s", strtotime($fecha));
}

// Consulta de vehículos
$consulta_vehiculos = mysqli_query($con, "
    SELECT DISTINCT padron, placa, idruta, idgps 
    FROM tblvehiculo 
    WHERE eliminado='1' 
      AND estado='1' 
      AND idruta IN('24','25')
    ORDER BY padron ASC
");

$error = '';
$vehiculos_info = [];
$time = '';
$time2 = '';

// Procesar el formulario
if (isset($_POST['submit'])) {
    $vehiculos = $_POST['vehicles'] ?? [];

    $fechaInicioDate = $_POST['time']       ?? '';
    $fechaInicioHour = $_POST['time_hour']  ?? '';
    $fechaFinDate    = $_POST['time2']      ?? '';
    $fechaFinHour    = $_POST['time2_hour'] ?? '';

    // Convertir a formato MySQL
    $time  = cambiaf_a_mysql($fechaInicioDate . ' ' . $fechaInicioHour);
    $time2 = cambiaf_a_mysql($fechaFinDate    . ' ' . $fechaFinHour);

    // Validaciones
    if (count($vehiculos) > 6) {
        $error = "Por favor seleccione máximo 6 vehículos";
    } elseif (count($vehiculos) == 0) {
        $error = "Por favor seleccione al menos 1 vehículo";
    } else {
        // Obtener datos de cada vehículo
        foreach ($vehiculos as $unitID) {
            $q = mysqli_query($con, "
                SELECT DISTINCT padron, placa, idruta, idgps
                FROM tblvehiculo
                WHERE idgps LIKE '%$unitID%'
                  AND eliminado='1'
                  AND estado='1'
                  AND idruta IN('24','25')
                ORDER BY padron ASC
            ");
            if ($ret = mysqli_fetch_array($q)) {
                $vehiculos_info[] = $ret;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mapa Múltiple de Recorridos</title>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />
    <!-- MarkerCluster CSS (opcional) -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.Default.css" />

    <style>
        /* Ocupa toda la pantalla */
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        /* El mapa de fondo */
        #mapid {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
            /* detrás de todo */
        }

        /* Panel superior: barra blanca para los botones */
        #control-panel {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            /* Altura fija */
            background: white;
            /* Solo cubre la zona de botones */
            display: flex;
            align-items: center;
            gap: 8px;
            /* Espacio horizontal entre botones */
            padding: 0 16px;
            /* Márgenes horizontales */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        /* Contenedor de tarjetas: debajo del panel, a la derecha */
        .vehicle-details {
            position: absolute;
            top: 60px;
            /* Empieza justo debajo del panel (60px de alto) */
            right: 10px;
            width: 300px;
            /* Ancho fijo para las tarjetas */
            max-height: calc(100vh - 70px);
            /* que no rebase la pantalla */
            overflow-y: auto;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            /* Apiladas verticalmente */
            gap: 10px;
            /* Separación entre tarjetas */
        }

        .vehicle-card {
            background: white;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            margin: 0;
        }

        .vehicle-card .card-content {
            padding: 10px;
        }

        /* Para el icono con el padrón (Leaflet) */
        .leaflet-div-icon {
            background: transparent;
            border: none;
        }
    </style>
</head>

<body>

    <?php if (!isset($_POST['submit']) || !empty($error)): ?>
        <!-- 
      ============================================
      FORMULARIO DE SELECCIÓN SI NO HAY SUBMIT 
      O HAY ALGÚN ERROR
    ============================================ 
    -->
        <div class="container section" style="margin-top:40px;">
            <h5 class="center-align">Seleccionar Vehículos (Máximo 6)</h5>

            <?php if (!empty($error)): ?>
                <div class="red-text center-align"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-content">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="input-field col s12">
                                <select name="vehicles[]" multiple>
                                    <option value="" disabled>Seleccione los vehículos</option>
                                    <?php while ($veh = mysqli_fetch_array($consulta_vehiculos)): ?>
                                        <option value="<?php echo $veh['idgps']; ?>">
                                            <?php echo $veh['padron'] . ' - ' . $veh['placa']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <label>Vehículos</label>
                            </div>
                        </div>
                        <!-- Campos de fecha y hora -->
                        <div class="row">
                            <div class="input-field col s6 m3">
                                <input type="text" class="datepicker" id="fechaInicioDate" name="time" required>
                                <label for="fechaInicioDate">Fecha Inicio</label>
                            </div>
                            <div class="input-field col s6 m3">
                                <input type="text" class="timepicker" id="fechaInicioTime" name="time_hour" required>
                                <label for="fechaInicioTime">Hora Inicio</label>
                            </div>
                            <div class="input-field col s6 m3">
                                <input type="text" class="datepicker" id="fechaFinDate" name="time2" required>
                                <label for="fechaFinDate">Fecha Fin</label>
                            </div>
                            <div class="input-field col s6 m3">
                                <input type="text" class="timepicker" id="fechaFinTime" name="time2_hour" required>
                                <label for="fechaFinTime">Hora Fin</label>
                            </div>
                        </div>
                        <!-- Botones rápidos -->
                        <div class="row center-align">
                            <a href="#" class="quick-time-select waves-effect waves-light btn blue lighten-2" data-hours="1">
                                <i class="material-icons left">hourglass_empty</i>
                                Última hora
                            </a>
                            <a href="#" class="quick-time-select waves-effect waves-light btn green lighten-2" data-hours="5">
                                <i class="material-icons left">hourglass_full</i>
                                Últimas 5 horas
                            </a>
                            <a href="#" class="quick-time-select waves-effect waves-light btn orange lighten-2" data-days="1">
                                <i class="material-icons left">history</i>
                                Ayer
                            </a>
                        </div>



                        <!-- Botón de envío -->
                        <div class="row center-align">
                            <button type="submit" name="submit" class="btn waves-effect waves-light">
                                <i class="material-icons left">map</i>
                                Ver en Mapa
                            </button>
                            <button id="backToForm" class="btn waves-effect waves-light white grey-text">
                                <a href="index.php"> <i class="material-icons left">arrow_back</i>Regresar </a>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Materialize JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                M.FormSelect.init(document.querySelectorAll('select'));
                M.Datepicker.init(document.querySelectorAll('.datepicker'), {
                    format: 'yyyy-mm-dd'
                });
                M.Timepicker.init(document.querySelectorAll('.timepicker'), {
                    twelveHour: false
                });

                // Botones rápidos (Última hora, 5 horas, ayer)
                document.querySelectorAll('.quick-time-select').forEach(function(elem) {
                    elem.addEventListener('click', function(e) {
                        e.preventDefault();
                        var hours = this.getAttribute('data-hours');
                        var days = this.getAttribute('data-days');
                        var endDate = new Date();
                        var startDate = new Date();

                        if (hours) startDate.setHours(endDate.getHours() - parseInt(hours));
                        if (days) startDate.setDate(endDate.getDate() - parseInt(days));

                        document.getElementById('fechaInicioDate').value = formatDate(startDate);
                        document.getElementById('fechaInicioTime').value = formatTime(startDate);
                        document.getElementById('fechaFinDate').value = formatDate(endDate);
                        document.getElementById('fechaFinTime').value = formatTime(endDate);

                        M.updateTextFields();
                    });
                });

                function formatDate(d) {
                    return d.getFullYear() + '-' +
                        String(d.getMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getDate()).padStart(2, '0');
                }

                function formatTime(d) {
                    return String(d.getHours()).padStart(2, '0') + ':' +
                        String(d.getMinutes()).padStart(2, '0');
                }
            });
        </script>

    <?php else: ?>
        <!-- 
      ============================================
      MAPA + PANEL SUPERIOR + TARJETAS
      (SI SE HA ENVIADO EL FORM Y NO HAY ERROR)
    ============================================
    -->
        <!-- Mapa de fondo -->
        <div id="mapid"></div>

        <!-- Panel superior (botones) -->
        <div id="control-panel">
            <button id="playAll" class="btn waves-effect waves-light blue">
                <i class="material-icons left">play_arrow</i>Iniciar
            </button>
            <button id="pauseAll" class="btn waves-effect waves-light yellow darken-2">
                <i class="material-icons left">pause</i>Pausar
            </button>
            <button id="resetAll" class="btn waves-effect waves-light red">
                <i class="material-icons left">restore</i>Reiniciar
            </button>
            <button id="speedUp" class="btn waves-effect waves-light green" title="Más rápido">
                <i class="material-icons">arrow_upward</i>
            </button>
            <button id="speedDown" class="btn waves-effect waves-light orange" title="Más lento">
                <i class="material-icons">arrow_downward</i>
            </button>
            <button id="backToForm" class="btn waves-effect waves-light grey">
                <i class="material-icons left">arrow_back</i>Regresar
            </button>
        </div>

        <!-- Tarjetas de vehículos, apiladas verticalmente -->
        <div class="vehicle-details">
            <?php foreach ($vehiculos_info as $v): ?>
                <div class="vehicle-card card" data-vehicle-id="<?php echo $v['idgps']; ?>">
                    <div class="card-content">
                        <span class="card-title">
                            <?php echo $v['padron'] . ' - ' . $v['placa']; ?>
                        </span>
                        <!-- Barra de progreso -->
                        <div class="progress">
                            <div class="determinate" style="width:0%"></div>
                        </div>
                        <!-- Info dinámica -->
                        <div class="vehicle-info">
                            <!-- Aquí se actualizará fecha/hora/velocidad -->
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Leaflet + MarkerCluster + Materialize JS -->
        <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/leaflet.markercluster.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Variables desde PHP
                const time = '<?php echo $time; ?>';
                const time2 = '<?php echo $time2; ?>';
                const vehicles = <?php echo json_encode($vehiculos_info); ?>;

                // Mapa
                const map = L.map('mapid').setView([-12.08188, -77.01697], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Reproducción
                let playbackSpeed = 1000; // Intervalo en ms
                let isPlaying = false;
                let playbackInterval;

                // Estructura de datos por vehículo
                const vehicleData = {};
                const colors = ['#FF0000', '#00FF00', '#0000FF', '#FF00FF', '#00FFFF', '#FFFF00', '#FC4903', '#FFAF00'];

                vehicles.forEach((obj, index) => {
                    vehicleData[obj.idgps] = {
                        id: obj.idgps,
                        padron: obj.padron,
                        placa: obj.placa,
                        color: colors[index % colors.length],
                        currentIndex: 0,
                        points: [],
                        marker: null,
                        polyline: null,
                        cluster: L.markerClusterGroup(),
                        isPlaying: false
                    };
                });

                // Cargar datos (fetch) para cada veh
                vehicles.forEach(veh => {
                    fetchData(veh.idgps);
                });

                async function fetchData(vehicleId) {
                    try {
                        // Ajusta la ruta de get_mapa.php según tu carpeta real
                        const url = `crud/recorrido/get_mapa.php?unitID=${vehicleId}&time=${encodeURIComponent(time)}&time2=${encodeURIComponent(time2)}`;
                        const resp = await fetch(url);
                        const data = await resp.json();
                        vehicleData[vehicleId].points = data;
                        initRoute(vehicleId);
                    } catch (e) {
                        console.error(`Error al cargar datos de veh ${vehicleId}:`, e);
                    }
                }

                function initRoute(vehicleId) {
                    const vd = vehicleData[vehicleId];
                    if (!vd.points || vd.points.length === 0) return;

                    vd.polyline = L.polyline([], {
                        color: vd.color
                    }).addTo(map);

                    // (Opcional) Marcadores estáticos:
                    /*
                    vd.points.forEach(p => {
                      const mk = L.marker([p.GPSPoint_lat, p.GPSPoint_lon]);
                      mk.bindPopup(`
                        <b>${vd.padron} - ${vd.placa}</b><br>
                        Fecha: ${p.Timestamp_date}<br>
                        Hora: ${p.Timestamp_time}<br>
                        Velocidad: ${p.Speed} km/h
                      `);
                      vd.cluster.addLayer(mk);
                    });
                    map.addLayer(vd.cluster);
                    */
                    updateVehicleInfo(vehicleId);
                }

                function updateVehicleMarker(vehicleId) {
                    const vd = vehicleData[vehicleId];
                    if (vd.currentIndex >= vd.points.length) {
                        vd.isPlaying = false;
                        return;
                    }
                    const p = vd.points[vd.currentIndex];
                    const pos = [p.GPSPoint_lat, p.GPSPoint_lon];

                    // Crear marcador la primera vez
                    if (!vd.marker) {
                        const iconHtml = `
            <div style="background-color:white; border:2px solid ${vd.color}; 
                        border-radius:50%; width:32px; height:32px; 
                        display:flex; align-items:center; justify-content:center; 
                        font-weight:bold;">
              ${vd.padron}
            </div>
          `;
                        vd.customIcon = L.divIcon({
                            html: iconHtml,
                            className: '',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        });
                        vd.marker = L.marker(pos, {
                            icon: vd.customIcon
                        }).addTo(map);
                    } else {
                        vd.marker.setLatLng(pos);
                    }

                    // Popup
                    vd.marker.bindPopup(`
          <b>${vd.padron} - ${vd.placa}</b><br>
          Fecha: ${p.Timestamp_date}<br>
          Hora: ${p.Timestamp_time}<br>
          Velocidad: ${p.Speed} km/h
        `);

                    // Dibujar polyline parcial
                    const partial = vd.points.slice(0, vd.currentIndex + 1)
                        .map(pt => [pt.GPSPoint_lat, pt.GPSPoint_lon]);
                    vd.polyline.setLatLngs(partial);

                    vd.currentIndex++;
                    updateVehicleInfo(vehicleId);
                }

                function updateVehicleInfo(vehicleId) {
                    const vd = vehicleData[vehicleId];
                    // Buscar la tarjeta con data-vehicle-id
                    const card = document.querySelector(`.vehicle-card[data-vehicle-id="${vehicleId}"]`);
                    if (!card) return;

                    // Progreso
                    const progress = (vd.points.length > 0) ?
                        (vd.currentIndex / vd.points.length) * 100 :
                        0;
                    card.querySelector('.determinate').style.width = `${progress}%`;

                    if (vd.points.length > 0) {
                        const idx = Math.min(vd.currentIndex, vd.points.length - 1);
                        const point = vd.points[idx];
                        const infoDiv = card.querySelector('.vehicle-info');
                        if (infoDiv) {
                            infoDiv.innerHTML = `
              <b>Última actualización:</b><br>
              Fecha: ${point.Timestamp_date}<br>
              Hora: ${point.Timestamp_time}<br>
              Velocidad: ${point.Speed} km/h
            `;
                        }
                    }
                }

                // Reproducción
                function startPlayback() {
                    if (!isPlaying) {
                        isPlaying = true;
                        playbackInterval = setInterval(() => {
                            let allFinished = true;
                            for (let vid in vehicleData) {
                                const v = vehicleData[vid];
                                if (v.currentIndex < v.points.length) {
                                    updateVehicleMarker(vid);
                                    allFinished = false;
                                }
                            }
                            if (allFinished) stopPlayback();
                        }, playbackSpeed);
                    }
                }

                function stopPlayback() {
                    clearInterval(playbackInterval);
                    isPlaying = false;
                }

                function resetPlayback() {
                    stopPlayback();
                    for (let vid in vehicleData) {
                        const v = vehicleData[vid];
                        v.currentIndex = 0;
                        if (v.marker) {
                            v.marker.remove();
                            v.marker = null;
                        }
                        if (v.polyline) {
                            v.polyline.setLatLngs([]);
                        }
                    }
                    startPlayback();
                }

                // Botones
                document.getElementById('playAll').addEventListener('click', startPlayback);
                document.getElementById('pauseAll').addEventListener('click', stopPlayback);
                document.getElementById('resetAll').addEventListener('click', resetPlayback);

                // Velocidad
                document.getElementById('speedUp').addEventListener('click', () => {
                    // Más rápido (divide el intervalo /2)
                    if (playbackSpeed > 125) {
                        playbackSpeed /= 2;
                        if (isPlaying) {
                            stopPlayback();
                            startPlayback();
                        }
                    }
                });
                document.getElementById('speedDown').addEventListener('click', () => {
                    // Más lento (x2)
                    playbackSpeed *= 2;
                    if (isPlaying) {
                        stopPlayback();
                        startPlayback();
                    }
                });

                // Regresar (recarga la misma página sin POST => formulario)
                document.getElementById('backToForm').addEventListener('click', () => {
                    window.location.href = '<?php echo basename(__FILE__); ?>';
                });
            });
        </script>
    <?php endif; ?>

</body>

</html>