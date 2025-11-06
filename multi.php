<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi Monitor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        nav {
            background-color: #26a69a;
            height: 64px;
            line-height: 64px;
            padding: 0 20px;
            margin-bottom: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        nav .brand-logo {
            display: flex;
            align-items: center;
            height: 100%;
            font-size: 1.5rem;
        }

        nav .brand-logo i {
            margin-right: 10px;
            line-height: inherit;
        }

        nav .right {
            font-size: 1.5rem;
            font-weight: 500;
        }

        .maps-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 15px;
            height: calc(100vh - 180px);
        }

        .map-box {
            border: 2px solid #26a69a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .map {
            height: 100%;
            min-height: 300px;
        }

        .selector {
            padding: 15px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .vehicle-info {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 15px;
            border-radius: 20px;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            text-align: center;
            font-weight: bold;
            min-width: 150px;
        }

        .leaflet-div-icon {
            background: transparent;
            border: none;
        }

        .marker-label {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            min-width: max-content;
            text-align: center;
            font-size: 12px;
            line-height: 1.4;
            border: 1px solid #26a69a;
        }

        select {
            font-family: 'Roboto', sans-serif;
        }

        .select-wrapper input.select-dropdown {
            border-bottom: 1px solid #26a69a;
        }

        .select-wrapper input.select-dropdown:focus {
            border-bottom: 1px solid #26a69a;
        }
    </style>
</head>

<body>
    <nav>
        <div class="nav-wrapper">
            <a href="/mapeo" class="brand-logo left">
                <i class="material-icons">arrow_back</i> Volver
            </a>
            <span class="right">Multi Monitor</span>
        </div>
    </nav>

    <div class="selector">
        <div class="row">
            <div class="input-field col s2">
                <select id="vehicleSelect1" class="vehicle-select">
                    <option value="">Seleccione vehículo 1</option>
                </select>
            </div>
            <div class="input-field col s2">
                <select id="vehicleSelect2" class="vehicle-select">
                    <option value="">Seleccione vehículo 2</option>
                </select>
            </div>
            <div class="input-field col s2">
                <select id="vehicleSelect3" class="vehicle-select">
                    <option value="">Seleccione vehículo 3</option>
                </select>
            </div>
            <div class="input-field col s2">
                <select id="vehicleSelect4" class="vehicle-select">
                    <option value="">Seleccione vehículo 4</option>
                </select>
            </div>
            <div class="input-field col s2">
                <select id="vehicleSelect5" class="vehicle-select">
                    <option value="">Seleccione vehículo 5</option>
                </select>
            </div>
            <div class="input-field col s2">
                <select id="vehicleSelect6" class="vehicle-select">
                    <option value="">Seleccione vehículo 6</option>
                </select>
            </div>
        </div>
    </div>

    <div class="maps-container">
        <div class="map-box">
            <div id="map1" class="map"></div>
            <div id="info1" class="vehicle-info"></div>
        </div>
        <div class="map-box">
            <div id="map2" class="map"></div>
            <div id="info2" class="vehicle-info"></div>
        </div>
        <div class="map-box">
            <div id="map3" class="map"></div>
            <div id="info3" class="vehicle-info"></div>
        </div>
        <div class="map-box">
            <div id="map4" class="map"></div>
            <div id="info4" class="vehicle-info"></div>
        </div>
        <div class="map-box">
            <div id="map5" class="map"></div>
            <div id="info5" class="vehicle-info"></div>
        </div>
        <div class="map-box">
            <div id="map6" class="map"></div>
            <div id="info6" class="vehicle-info"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let maps = {};
        let markers = {};
        let selectedVehicles = {};

        function createCustomIcon(vehicle) {
            return L.divIcon({
                className: 'leaflet-div-icon',
                html: `<div style="position: relative;">
                        <i class="material-icons" style="font-size: 24px; color: #26a69a;">directions_bus</i>
                        <div class="marker-label">${vehicle.padron}<br>${vehicle.placa}</div>
                      </div>`,
                iconSize: [40, 40],
                iconAnchor: [20, 40]
            });
        }

        function initMaps() {
            for (let i = 1; i <= 6; i++) {
                maps[i] = L.map(`map${i}`).setView([-12.0464, -77.0428], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(maps[i]);

                markers[i] = L.marker([0, 0]).addTo(maps[i]);
                markers[i].setOpacity(0);
            }
        }

        function loadVehicles() {
            fetch('crud/vehiculo/get_list.php')
                .then(response => response.json())
                .then(data => {
                    updateSelects(data);
                    updateVehiclePositions(data);
                })
                .catch(error => {
                    console.error('Error cargando vehículos:', error);
                    M.toast({
                        html: 'Error al cargar los vehículos'
                    });
                });
        }

        function updateSelects(data) {
            const selects = document.querySelectorAll('.vehicle-select');
            selects.forEach(select => {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccione vehículo</option>';
                data.forEach(vehicle => {
                    select.innerHTML += `<option value="${vehicle.idvehiculo}" 
                        ${currentValue === vehicle.idvehiculo ? 'selected' : ''}>
                        ${vehicle.padron} - ${vehicle.placa}
                    </option>`;
                });
                M.FormSelect.init(select);
            });
        }

        function updateVehiclePositions(data) {
            for (let i = 1; i <= 6; i++) {
                const selectedId = document.getElementById(`vehicleSelect${i}`).value;
                if (selectedId) {
                    const vehicle = data.find(v => v.idvehiculo === selectedId);
                    if (vehicle) {
                        const position = [parseFloat(vehicle.lat), parseFloat(vehicle.lon)];

                        if (markers[i]) {
                            maps[i].removeLayer(markers[i]);
                        }

                        markers[i] = L.marker(position, {
                            icon: createCustomIcon(vehicle)
                        }).addTo(maps[i]);

                        maps[i].setView(position);
                        document.getElementById(`info${i}`).innerHTML =
                            `<i class="material-icons tiny">directions_bus</i> ${vehicle.padron} | ${vehicle.placa}`;
                    }
                } else {
                    if (markers[i]) {
                        maps[i].removeLayer(markers[i]);
                        document.getElementById(`info${i}`).innerHTML = '';
                    }
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initMaps();
            loadVehicles();
            setInterval(loadVehicles, 10000);

            document.querySelectorAll('.vehicle-select').forEach(select => {
                select.addEventListener('change', loadVehicles);
                M.FormSelect.init(select);
            });

            M.AutoInit();
        });
    </script>
</body>

</html>