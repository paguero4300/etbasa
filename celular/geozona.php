<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Geozona</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        #map {
            height: 400px;
        }
    </style>
</head>
<?php include 'navbar.php'; ?>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Crear Geozona</h1>
        
        <div id="map" class="mb-4 rounded shadow-lg"></div>
        
        <form action="save_geofence.php" method="post" class="bg-white p-6 rounded shadow-lg">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold mb-2">Nombre de la Geozona:</label>
                <input type="text" id="name" name="name" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="latitude" class="block text-sm font-bold mb-2">Latitud:</label>
                <input type="number" id="latitude" name="latitude" step="any" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="longitude" class="block text-sm font-bold mb-2">Longitud:</label>
                <input type="number" id="longitude" name="longitude" step="any" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <button id="goTo" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mb-4">
                Ir a las coordenadas
            </button>
            <input type="hidden" id="coordinates" name="coordinates" required>
            <input type="submit" value="Guardar Geozona" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        // Inicializar el mapa
        var map = L.map('map').setView([0, 0], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Ubicar al usuario
        map.locate({setView: true, maxZoom: 16});

        // Al encontrar al usuario, colocar un marcador en su ubicación
        map.on('locationfound', function(e) {
            L.marker(e.latlng).addTo(map).bindPopup('Estás aquí').openPopup();
        });

        // Inicializar herramienta de dibujo
        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: {
                polygon: true,
                polyline: false,
                rectangle: false,
                circle: false,
                marker: false
            },
            edit: {
                featureGroup: drawnItems,
                edit: true,
                remove: true
            }
        });

        map.addControl(drawControl);

        //crear nuevo elemento
        map.on(L.Draw.Event.CREATED, function (event) {
            var layer = event.layer;
            drawnItems.addLayer(layer);
            var coordinates = layer.getLatLngs();
            var coordStr = coordinates[0].map(coord => coord.lat + ' ' + coord.lng).join(', ');
            document.getElementById('coordinates').value = coordStr;
        });

        
        //editar geocerca
        map.on(L.Draw.Event.EDITED, function (event) {
            var layers = event.layers;
            layers.eachLayer(function(layer) {
            var updatedCoords = layer.getLatLngs();
            var updatedCoordStr = updatedCoords[0].map(coord => coord.lat + ' ' + coord.lng).join(', ');
            var geozoneId = layer._geofenceId;
            updateGeofenceInDatabase(geozoneId, updatedCoordStr);
            });
        });

        map.on(L.Draw.Event.DELETED, function (event) {
            var layers = event.layers;
            layers.eachLayer(function(layer) {
            var geozoneId = layer._geofenceId;
            deleteGeofenceFromDatabase(geozoneId);
            });
        });




        // Mover el mapa a las coordenadas especificadas
        document.getElementById('goTo').addEventListener('click', function (e) {
            e.preventDefault();
            var lat = parseFloat(document.getElementById('latitude').value);
            var lng = parseFloat(document.getElementById('longitude').value);
            if (!isNaN(lat) && !isNaN(lng)) {
                map.flyTo([lat, lng], 16);
            }
        });



function updateGeofenceInDatabase(geozoneId, updatedCoords) {
    // Crear los datos del formulario a enviar
    var formData = new FormData();
    formData.append('geozone_id', geozoneId);
    formData.append('coordinates', updatedCoords);
    
    // Enviar una solicitud POST al servidor
    fetch('update_geofence.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('SQL Query:', data.sql);
        if (data.status === 'success') {
            // Aquí puedes manejar la respuesta exitosa del servidor
            console.log('Geofence updated:', data.message);
            alert('Geocerca actualizada con éxito.');
        } else {
            // Aquí puedes manejar los errores que el servidor reportó
            console.error('Error updating geofence:', data.message);
            alert('Error al actualizar la geocerca: ' + data.message);
        }
    })
    .catch(error => {
        // Aquí puedes manejar los errores de red o de otro tipo que pueden ocurrir al enviar la solicitud
        console.error('Network error:', error);
        alert('Error de red: ' + error.message);
    });
}




                // Cargar las geozonas existentes del servidor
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
                            console.log('Raw polygon data:', geozone.polygon);
                            let coordString = geozone.polygon.replace('POLYGON((', '').replace('))', '');
                            let coordPairs = coordString.split(',');
                            let coords = coordPairs.map(pair => {
                                let [lat, lng] = pair.trim().split(' ').map(Number);
                                return [lat, lng];
                            });

                            console.log('Converted polygon data:', coords);
                            if (coords && Array.isArray(coords)) {
                                let polygon = L.polygon(coords);
                                polygon._geofenceId = geozone.id;
                                polygon.addTo(map).bindPopup(geozone.name);
                                drawnItems.addLayer(polygon);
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


function deleteGeofenceFromDatabase(geozoneId) {
    // Crear los datos del formulario a enviar
    var formData = new FormData();
    formData.append('geozone_id', geozoneId);
    
    // Enviar una solicitud POST al servidor
    fetch('delete_geofence.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        alert('Geocerca eliminada con éxito.');
        // Aquí puedes manejar la respuesta del servidor, como confirmar que la geocerca se ha eliminado correctamente
        console.log('Geofence deleted:', data);
        // Aquí podrías también remover la geocerca del mapa, si lo deseas
    })
    .catch(error => {
        // Aquí puedes manejar los errores, como mostrar un mensaje de error al usuario
        console.error('Error deleting geofence:', error);
    });
}

















window.addEventListener('load', loadGeozones);
    </script>
</body>
</html>
