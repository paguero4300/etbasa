var refreshTimer = 10;

function iniciar() {
    var g = google.maps;
    var a = new google.maps.LatLng(-12.0662, -76.9908),
        o = {
            center: a,
            zoom: 11,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
                position: google.maps.ControlPosition.TOP_RIGHT
            },
            styles: [{
                "featureType": "water",
                "stylers": [{
                    "color": "#19a0d8"
                }]
            }, {
                "featureType": "administrative",
                "elementType": "labels.text.stroke",
                "stylers": [{
                    "color": "#ffffff"
                }, {
                    "weight": 6
                }]
            }, {
                "featureType": "administrative",
                "elementType": "labels.text.fill",
                "stylers": [{
                    "color": "#e85113"
                }]
            }, {
                "featureType": "road.highway",
                "elementType": "geometry.stroke",
                "stylers": [{
                    "color": "#efe9e4"
                }, {
                    "lightness": -40
                }]
            }, {
                "featureType": "road.arterial",
                "elementType": "geometry.stroke",
                "stylers": [{
                    "color": "#efe9e4"
                }, {
                    "lightness": -20
                }]
            }, {
                "featureType": "road",
                "elementType": "labels.text.stroke",
                "stylers": [{
                    "lightness": 100
                }]
            }, {
                "featureType": "road",
                "elementType": "labels.text.fill",
                "stylers": [{
                    "lightness": -100
                }]
            }, {
                "featureType": "road.highway",
                "elementType": "labels.icon"
            }, {
                "featureType": "landscape",
                "elementType": "labels",
                "stylers": [{
                    "visibility": "off"
                }]
            }, {
                "featureType": "landscape",
                "stylers": [{
                    "lightness": 20
                }, {
                    "color": "#efe9e4"
                }]
            }, {
                "featureType": "landscape.man_made",
                "stylers": [{
                    "visibility": "off"
                }]
            }, {
                "featureType": "water",
                "elementType": "labels.text.stroke",
                "stylers": [{
                    "lightness": 100
                }]
            }, {
                "featureType": "water",
                "elementType": "labels.text.fill",
                "stylers": [{
                    "lightness": -100
                }]
            }, {
                "featureType": "poi",
                "elementType": "labels.text.fill",
                "stylers": [{
                    "hue": "#11ff00"
                }]
            }, {
                "featureType": "poi",
                "elementType": "labels.text.stroke",
                "stylers": [{
                    "lightness": 100
                }]
            }, {
                "featureType": "poi",
                "elementType": "labels.icon",
                "stylers": [{
                    "hue": "#4cff00"
                }, {
                    "saturation": 58
                }]
            }, {
                "featureType": "poi",
                "elementType": "geometry",
                "stylers": [{
                    "visibility": "on"
                }, {
                    "color": "#f0e4d3"
                }]
            }, {
                "featureType": "road.highway",
                "elementType": "geometry.fill",
                "stylers": [{
                    "color": "#efe9e4"
                }, {
                    "lightness": -25
                }]
            }, {
                "featureType": "road.arterial",
                "elementType": "geometry.fill",
                "stylers": [{
                    "color": "#efe9e4"
                }, {
                    "lightness": -10
                }]
            }, {
                "featureType": "poi",
                "elementType": "labels",
                "stylers": [{
                    "visibility": "simplified"
                }]
            }]
        };
    map = new google.maps.Map(document.getElementById("map-canvas"), o);
    cargarInfo();
    handleFleet = setInterval("cargarInfo();", refreshTimer * 1000);

    trafficLayer = new google.maps.TrafficLayer();
    google.maps.event.addDomListener(document.getElementById('trafficToggle'), 'click', toggleTraffic);
    grifosLayerVisible = false;

}


function cargarInfo() {

    logg("function: cargarInfo()");
    $.ajax({
        type: "POST",
        url: "procesos/recibo.php",
        beforeSend: function (xhr) {
            // $("#overlay").fadeIn(300);
        },
        timeout: 20000,
        error: function (x, t, m) {
            if (t === "timeout") {
                logg("Error: Se sobrepasó el tiempo de espera");
            } else {
                logg(t);
            }
        },
        success: function (datos) {

            deleteMarkers();
            var ajaxData = $.parseJSON(datos);
            $.each(ajaxData, function (index, value) {
                var latlong = new google.maps.LatLng(ajaxData[index].latitud, ajaxData[index].longitud),
                    contenido = "<div class='map-info-window'>";
                contenido += "<b>PAD:</b>" + ajaxData[index].padron + "</br>";
                contenido += "<b>PLACA:</b>" + ajaxData[index].placa + "</br>";
                contenido += "<b>FECHA GPS:</b>" + ajaxData[index].fecha + "</br>";
                contenido += "<b>VELOCIDAD:</b>" + ajaxData[index].velocidad + " KM/H </br>";
                contenido += "<b>VUELTAS:</b>" + ajaxData[index].numeroVuelta + "</br>";
                contenido += "<b>TERMINAL DESPACHO:</b>" + ajaxData[index].terminalDespacho + "</br>";
                contenido += "<b>FECHA DESPACHO:</b>" + ajaxData[index].fechaDespacho + "</br>";
                contenido += "<b>HORA DESPACHO:</b>" + ajaxData[index].horaDespacho + "</br>";
                contenido += "<b>CONDUCTOR:</b>" + ajaxData[index].conductor + "</br>";
                contenido += "<b>COBRADOR:</b>" + ajaxData[index].cobrador + "</br>";

                informacion = new google.maps.InfoWindow({
                    content: contenido
                }),


                    pushpin = getHeadingPushpin(ajaxData[index].heading, ajaxData[index].velocidad);
                labels = getLabel(ajaxData[index].terminalDespacho, ajaxData[index].fechaDespacho, ajaxData[index].codigoruta);
                marker = new MarkerWithLabel({
                    position: latlong,
                    map: map,
                    icon: pushpin,
                    labelContent: ajaxData[index].padron,
                    labelAnchor: new google.maps.Point(22, 0),
                    labelClass: labels,
                    infowindow: informacion,
                    labelInBackground: true
                })


                markers.push(marker)
                popups.push(informacion)
                google.maps.event.addListener(marker, "click", function () {
                    this.infowindow.open(map, this)
                })
            });

        }
    });

}


function limpiarMapa() {
    if (markers)
        for (var a = 0; a < markers.length; a++)
            google.maps.event.removeListener(popups[a].listener), markers[a].setMap(null);
    markers.length = 0, popups.length = 0
    markers = [];

}




function getHeadingPushpin(heading, speed) {
    var pushpin = 'images/point/pp_stop.png';

    if (speed > 0) {
        if (heading >= 338 && heading <= 360) {
            pushpin = 'images/point/pp_n.png';
        } else if (heading >= 0 && heading < 24) {
            pushpin = 'images/point/pp_n.png';
        } else if (heading >= 24 && heading < 68) {
            pushpin = 'images/point/pp_ne.png';
        } else if (heading >= 68 && heading < 113) {
            pushpin = 'images/point/pp_e.png';
        } else if (heading >= 113 && heading < 158) {
            pushpin = 'images/point/pp_se.png';
        } else if (heading >= 158 && heading < 203) {
            pushpin = 'images/point/pp_s.png';
        } else if (heading >= 203 && heading < 248) {
            pushpin = 'images/point/pp_so.png';
        } else if (heading >= 248 && heading < 293) {
            pushpin = 'images/point/pp_o.png';
        } else if (heading >= 293 && heading < 338) {
            pushpin = 'images/point/pp_no.png';
        }
    }

    return pushpin
};


function getLabel(sentido, fechaDespacho, ruta) {
    var style = "labels";
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    if (dd < 10) {
        dd = '0' + dd;
    }
    if (mm < 10) {
        mm = '0' + mm;
    }
    today = yyyy + '-' + mm + '-' + dd;

    var rutaNum = parseInt(ruta, 10);

    if (fechaDespacho === today) {
        if (sentido === "A" && rutaNum === 24) {
            style = "ida24";
        } else if (sentido === "B" && rutaNum === 24) {
            style = "vuelta24";
        } else if (sentido === "A" && rutaNum === 25) {
            style = "ida25";
        } else if (sentido === "B" && rutaNum === 25) {
            style = "vuelta25";
        }
    }

    return style;
}






function deleteMarkers() {
    for (var i = 0; i < markers.length; i++) {
        markers[i].setMap(null);
    }
    markers = [];
};




function logg(msj) {
    var d = new Date();
    var thisTime = d.getHours() + ":" + d.getMinutes() + ":" + d.getSeconds();
    console.log(thisTime + "  -> " + msj);
};


let polylines = {
    '24_1': null,
    '24_2': null,
    '25_1': null,
    '25_2': null
};

let isEditingMode = false;

function toggleEditMode() {
    isEditingMode = !isEditingMode;
    Object.values(polylines).forEach(polyline => {
        if (polyline) {
            polyline.setEditable(isEditingMode);
        }
    });
    $('#editRouteToggle').toggleClass('red', isEditingMode);
    $('#saveRouteChanges').toggle(isEditingMode);
}

function saveRouteChanges() {
    let updatedRoutes = {};
    Object.keys(polylines).forEach(key => {
        if (polylines[key]) {
            updatedRoutes[key] = polylines[key].getPath().getArray().map(latLng => ({
                lat: latLng.lat(),
                lng: latLng.lng()
            }));
        }
    });

    $.ajax({
        type: "POST",
        url: "crud/ruta/updateroute.php",
        data: JSON.stringify(updatedRoutes),
        contentType: "application/json",
        success: function (response) {
            console.log("Rutas actualizadas con éxito");
            M.toast({ html: 'Cambios guardados correctamente' });
            toggleEditMode(); // Desactivar modo de edición después de guardar
        },
        error: function (xhr, status, error) {
            console.error("Error al guardar los cambios:", error);
            M.toast({ html: 'Error al guardar los cambios', classes: 'red' });
        }
    });
}

// Modificar la función getRoute para usar las nuevas variables globales
function getRoute() {
    console.log("function-> getRoute()");
    $.ajax({
        type: "POST",
        url: "crud/ruta/getroute.php",
        success: function (datos) {
            var ajaxData = $.parseJSON(datos);

            var coordenadas = {
                '24_1': [],
                '24_2': [],
                '25_1': [],
                '25_2': []
            };

            $.each(ajaxData, function (index, value) {
                const key = `${value.idruta}_${value.sentido}`;
                if (coordenadas[key]) {
                    coordenadas[key].push(new google.maps.LatLng(value.latitud, value.longitud));
                }
            });

            const colors = {
                '24_1': "blue",
                '24_2': "green",
                '25_1': "yellow",
                '25_2': "orange"
            };

            Object.keys(coordenadas).forEach(key => {
                if (polylines[key]) {
                    polylines[key].setMap(null);
                }
                polylines[key] = new google.maps.Polyline({
                    geodesic: true,
                    path: coordenadas[key],
                    strokeColor: colors[key],
                    strokeOpacity: 1,
                    strokeWeight: 3,
                    editable: isEditingMode
                });
                polylines[key].setMap(map);
            });
        }
    });
}

// Agregar event listeners para los nuevos botones
$(document).ready(function () {
    $('#editRouteToggle').click(toggleEditMode);
    $('#saveRouteChanges').click(saveRouteChanges);
});






let grifosMarkers = [];
let grifosLayerVisible = false;

// Funci�n para mostrar/ocultar los grifos
function toggleGrifosLayer() {
    if (grifosLayerVisible) {
        hideGrifosMarkers();
        grifosLayerVisible = false;
        M.toast({ html: 'Grifos ocultados' });
    } else {
        showGrifosMarkers();
        grifosLayerVisible = true;
        M.toast({ html: 'Grifos mostrados' });
    }
}

// Mostrar los marcadores de grifos en el mapa
function showGrifosMarkers() {
    $.ajax({
        url: "php/grifos.php",
        method: "GET",
        dataType: "json",
        success: function (grifos) {
            grifos.forEach(function (grifo) {
                let marker = new google.maps.Marker({
                    position: new google.maps.LatLng(grifo.latitud, grifo.longitud),
                    map: map,
                    title: grifo.nombre,
                    icon: "grifo.png",
                    scaledSize: new google.maps.Size(24, 24), // Ajusta el tamaño (ancho, alto)
                    origin: new google.maps.Point(0, 0), // Origen del ícono
                    anchor: new google.maps.Point(12, 12) // Punto de anclaje
                });

                // Crear una ventana de informaci�n para el marcador
                let infoWindow = new google.maps.InfoWindow({
                    content: `<div>
                                <strong>${grifo.nombre}</strong><br>
                                Latitud: ${grifo.latitud}<br>
                                Longitud: ${grifo.longitud}
                              </div>`
                });

                // Agregar evento click al marcador para mostrar la informaci�n
                marker.addListener("click", function () {
                    infoWindow.open(map, marker);
                });

                // Guardar el marcador en el array
                grifosMarkers.push(marker);
            });
        },
        error: function () {
            console.error("Error al cargar los grifos");
        }
    });
}

// Ocultar los marcadores de grifos
function hideGrifosMarkers() {
    grifosMarkers.forEach(function (marker) {
        marker.setMap(null);
    });
    grifosMarkers = [];
}






























var map, markers = [],
    popups = [],
    live = 0,
    padron, historicalOverlay, auto;



//]]>