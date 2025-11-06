<!DOCTYPE html>
<html lang="en">

<head>
    <?php 
include("navbar.php");
?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa en vivo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <link rel="stylesheet" href="estilomapa.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>

<body class="bg-gray-100">

    <!-- Contenedor Principal -->
    <div class="flex h-screen">

        <!-- Panel Lateral con mejoras visuales -->
        <div id="deviceList" class="w-1/7  bg-blue-900 p-4 overflow-y-auto text-white shadow-lg">


        </div>

        <!-- Mapa -->
        <div class="w-full">
            <div id="mapid" class="h-full"></div>
        </div>

    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/bbecquet/Leaflet.RotatedMarker@latest/leaflet.rotatedMarker.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-polylinedecorator/1.1.0/leaflet.polylineDecorator.min.js">
    </script>

    <script>
    const map = L.map('mapid').setView([-12.0464, -77.0428], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    const customIcon = L.divIcon({
        className: 'custom-icon',
        iconSize: [25, 50]
    });

    let markersGroup;

    function getCurrentDateInLima() {
        let currentDate = new Date();
        let offset = -5.0; // Offset para Lima/Peru
        let utc = currentDate.getTime() + currentDate.getTimezoneOffset() * 60000;
        return new Date(utc + (3600000 * offset));
    }


    function updateMap() {
        if (markersGroup) {
            map.removeLayer(markersGroup);
        }
        markersGroup = L.layerGroup().addTo(map);

        let currentDate = getCurrentDateInLima();

        fetch('api.php').then(response => response.json()).then(data => {
            const deviceList = document.getElementById('deviceList');
            deviceList.innerHTML = '';

            data.forEach(item => {
                let popupContent = `
                        Padron: ${item.padron}<br>
                        Velocidad: ${item.speed}<br>
                        Fecha y Hora: ${item.fechayhora}<br>
                        Batería: ${item.battery_level}%`;
                let rotation = item.bearing || 0;

                let itemDate = new Date(item.fechayhora);
                let difference = currentDate - itemDate;
                let outdated = difference > 5 * 60 * 1000;

                let directionClass;
                let radians = rotation * (Math.PI / 180);
                if (Math.cos(radians) >= 0) {
                    directionClass = 'up';
                } else {
                    directionClass = 'down';
                }

                L.marker([item.latitude, item.longitude], {
                        icon: L.divIcon({
                            className: 'custom-icon',
                            html: `<div class="icon-content" data-padron="${item.padron}">
                                <span class="direction-arrow ${directionClass}" style="transform: rotate(${rotation}deg)"></span>
                            </div>`,
                            iconSize: [25, 50],
                            iconAnchor: [12.5, 25]
                        })
                    })

                    .addTo(markersGroup)
                    .bindPopup(popupContent);


                const listItem = document.createElement('div');
                listItem.className =
                    'flex flex-col items-start p-2 hover:bg-green-700 cursor-pointer mb-2 rounded text-xs';

                let iconContent = `
                
                ${item.padron}`;

                if (outdated) {
                    iconContent += `<i class="fas fa-exclamation-circle outdated ml-5"></i>`;
                }

                listItem.innerHTML = `
                <span class="date-info mb-1 text-yellow-400 text-xs">${item.fechayhora}</span>
                ${iconContent}
            `;


                listItem.addEventListener('click', () => {
                    map.setView([item.latitude, item.longitude], 15);
                });
                deviceList.appendChild(listItem);


            });
        });

    }

    function loadGeozones() {
        fetch('get_geozones.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                data.forEach(geozone => {
                    try {
                        let coordString = geozone.polygon.replace('POLYGON((', '').replace('))', '');
                        let coordPairs = coordString.split(',');
                        let coords = coordPairs.map(pair => {
                            let [lat, lng] = pair.trim().split(' ').map(Number);
                            return [lat, lng];
                        });

                        if (coords && Array.isArray(coords)) {
                            let polygon = L.polygon(coords);
                            polygon._geofenceId = geozone.id;
                            polygon.addTo(map).bindPopup(geozone.name);
                        } else {
                            console.error('Invalid polygon coordinates:', coords);
                        }

                    } catch (error) {
                        console.error('Error creating polygon for geozone:', geozone, error);
                    }
                });
            })
            .catch(error => {
                console.error('Error loading geozones:', error);
            });
    }

    loadGeozones();
    updateMap();
    setInterval(updateMap, 10000);
    </script>
</body>

</html>