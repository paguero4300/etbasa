
document.addEventListener("DOMContentLoaded", () => {
    loadIMEIOptions();

   

    document.getElementById("showRoute").addEventListener("click", showRoute);
    document.getElementById("clusterToggle").addEventListener("change", toggleClustering);
   // loadGeozones();
});


//validamos el imei
document.getElementById('imei').addEventListener('change', function() {
    if (this.selectedOptions.length > 5) {
        alert('Solo puedes seleccionar un máximo de 5 elementos.');
        // Obteniendo el último elemento seleccionado y des-seleccionándolo
        this.selectedOptions[this.selectedOptions.length - 1].selected = false;
    }
});


document.getElementById('showRoute').addEventListener('click', function(e) {
    const imeiSelect = document.getElementById('imei');

    // Verificar si algún IMEI está seleccionado
    if (imeiSelect.selectedIndex === -1) {
        alert('Por favor, selecciona un IMEI antes de mostrar el recorrido.');
        e.preventDefault(); // Esto previene que cualquier acción adicional se ejecute
        return;
    }
});


let geozoneGroup = L.layerGroup(); 
document.addEventListener('DOMContentLoaded', function() {
    // Tu código aquí
    document.getElementById('geozoneToggle').addEventListener('change', function() {
        if (this.checked) {
            loadGeozones(); // Carga las geozonas si el checkbox está seleccionado
        } else {
            map.removeLayer(geozoneGroup);
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const startTimeInput = document.getElementById('startTime');

    let currentDateTime = new Date(); // Obtiene la fecha y hora actual
    currentDateTime.setMinutes(currentDateTime.getMinutes() - 20); // Resta 20 minutos

    // Convierte la hora y minutos a un formato HH:mm
    const twoDigits = (num) => String(num).padStart(2, '0');
    const timeString = `${twoDigits(currentDateTime.getHours())}:${twoDigits(currentDateTime.getMinutes())}`;

    startTimeInput.value = timeString;
});

function loadIMEIOptions() {
    fetch('load_combobox.php')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById("imei");
            data.forEach(item => {
                const option = document.createElement("option");
                option.value = item.imei;
                option.textContent = item.padron;
                select.appendChild(option);
            });
        });
}

let map;
let markersCluster;
let markers = [];


function showRoute() {

    const imeis = [...document.getElementById("imei").selectedOptions].map(opt => opt.value);
    const date = document.getElementById("date").value;
    const startTime = document.getElementById("startTime").value;
    const endTime = document.getElementById("endTime").value;
    const iconUrls = ['icon1.png', 'icon2.png', 'icon3.png', 'icon4.png', 'icon5.png'];

    const colors = ['red', 'blue', 'green', 'purple', 'orange', 'brown', 'cyan', 'magenta', 'yellow', 'black'];

    function getIconForImei(imei) {
        const imeiString = String(imei);
        if (imeis.includes(imeiString)) {
            return iconUrls[imeis.indexOf(imeiString) % iconUrls.length];
        } else {
            console.log('No se encuentra índice para IMEI:', imeiString);
            return 'icon.png';
        }
    }

    function getColorForImei(imei) {
        return colors[imeis.indexOf(imei) % colors.length];
    }

    if (date === '') {
        alert('Por favor, selecciona una fecha válida.');
        return; // Salir de la función si la fecha no es válida
    }

    // Mostrar el loader antes de iniciar la llamada
    document.getElementById("loader").style.display = 'flex';

    fetch(`get_route.php?imei=${imeis}&date=${date}&startTime=${startTime}&endTime=${endTime}`)
        .then(response => response.json())
        .then(data => {
            if (map) {
                map.remove();
            }

            map = L.map('map', {
                zoomAnimation: false,
                fadeAnimation: false
            }).setView([data[0].latitude, data[0].longitude], 13);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            const isClustering = document.getElementById("clusterToggle").checked;
            
            if (isClustering && markersCluster) {
                map.removeLayer(markersCluster);
            }
            markers.forEach(marker => {
                map.removeLayer(marker);
            });
            markers = [];
            
            if (isClustering) {
                markersCluster = L.markerClusterGroup();
            }

            // Organizar datos por IMEI
            const dataByImei = {};
            data.forEach(point => {
                if (!dataByImei[point.imei]) {
                    dataByImei[point.imei] = [];
                }
                dataByImei[point.imei].push(point);
            });

            // Por cada IMEI, trazar un polyline y agregar marcadores
            Object.keys(dataByImei).forEach(imei => {
                const routeColor = getColorForImei(imei);
                const pointsForImei = dataByImei[imei];
                
                const route = pointsForImei.map(point => [point.latitude, point.longitude]);
                L.polyline(route, { color: routeColor }).addTo(map);

                pointsForImei.forEach(point => {
                    const currentIconUrl = getIconForImei(point.imei);
                    const currentIcon = new L.Icon({
                        iconUrl: currentIconUrl,
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34]
                    });

                    const marker = L.marker([point.latitude, point.longitude], {
                        icon: currentIcon,
                        bounceOnAdd: false
                    });
                    
                    marker.bindPopup(
                        `<b>Fecha y Hora:</b> ${point.fechayhora}<br>` +
                        `<b>Nivel de Batería:</b> ${point.battery_level}<br>` +
                        `<b>Nombre Geozona:</b> ${point.nombre_geozona}<br/>`+
                        `<b>Padron:</b> ${point.padron}`
                    );
                    
                    if (isClustering) {
                        markersCluster.addLayer(marker);
                    } else {
                        markers.push(marker);
                        marker.addTo(map);
                    }
                });
            });

            if (isClustering) {
                map.addLayer(markersCluster);
            }

            loadGeozones();

            // Ocultar el loader cuando la llamada se completa exitosamente
            document.getElementById("loader").style.display = 'none';
        })
        .catch((error) => {
            console.error('Error:', error);

            // Ocultar el loader si hay un error
            document.getElementById("loader").style.display = 'none';
        });
}


function toggleClustering() {
    showRoute();
}



function loadGeozones() {
    // Limpiar las geozonas existentes antes de cargarlas de nuevo.
    geozoneGroup.clearLayers();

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
                        polygon.bindPopup(geozone.name);
                        geozoneGroup.addLayer(polygon);
                    } else {
                        console.error('Invalid polygon coordinates:', coords);
                    }

                } catch (error) {
                    console.error('Error creating polygon for geozone:', geozone, error);
                }
            });

            // Aquí es donde decidimos si mostramos u ocultamos las geozonas.
            const shouldShowGeozones = document.getElementById('geozoneToggle').checked;
            if (shouldShowGeozones) {
                map.addLayer(geozoneGroup);
            } else {
                map.removeLayer(geozoneGroup);
            }
        })
        .catch(error => {
            console.error('Error loading geozones:', error);
        });
}