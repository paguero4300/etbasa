<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/MarkerCluster.Default.css" />
    <script src="
https://cdn.jsdelivr.net/npm/heroicons-css@0.1.1/heroicons.min.js
"></script>
    <link href="
https://cdn.jsdelivr.net/npm/heroicons-css@0.1.1/heroicons.min.css
" rel="stylesheet">

    <title>GPS Tracker</title>
    <style type="text/css">
    .rotated-icon {
        transform-origin: 50% 50% !important;
    }

    #app {
        display: flex;
        flex-direction: column;
        height: 100vh;
        /* 100% of the browser window height */
    }

    #options {
        flex: 0 0 auto;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        padding: 10px;
        background: #f1f1f1;
    }

    #options>div {
        margin-right: 10px;
    }

    #map {
        flex: 1 1 auto;
    }

    #loader {
        display: none;

        align-items: center;
        justify-content: center;
        position: fixed;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(255, 255, 255, 0.9);
        z-index: 1000;
    }

    #loader::before {
        content: "";
        width: 24px;
        height: 24px;
        border: 3px solid #555;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }
    </style>
</head>
<?php include 'navbar.php'; ?>

<body class="bg-gray-200">
    <div id="app">
        <div id="options" class="p-4 space-y-4">
            <div class="flex flex-col mb-4 space-y-2">
                <label for="imei" class="text-sm font-medium text-gray-700">PADRON:</label>
                <select id="imei" name="imei" multiple size="5" class="p-2 border rounded"></select>
            </div>

            <div class="flex flex-col mb-4 space-y-2">
                <label for="date" class="text-sm font-medium text-gray-700">FECHA:</label>
                <input type="date" id="date" name="date" class="p-2 border rounded" required>
            </div>

            <div class="flex justify-between mb-4 space-x-4">
                <div class="flex flex-col w-1/2">
                    <label for="startTime" class="text-sm font-medium text-gray-700">INICIO:</label>
                    <input type="time" id="startTime" value="00:00" class="p-2 border rounded">
                </div>

                <div class="flex flex-col w-1/2">
                    <label for="endTime" class="text-sm font-medium text-gray-700">FIN:</label>
                    <input type="time" id="endTime" value="23:59" class="p-2 border rounded">
                </div>
            </div>

            <div class="flex items-center mb-4 space-x-2">
                <input type="checkbox" id="clusterToggle" class="ml-2" checked>
                <label for="clusterToggle" class="text-sm font-medium text-gray-700 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <!-- Example Heroicon: solid/star -->
                        <path
                            d="M6 2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H6zm1 14v-2h2v2H7zm0-4v-2h2v2H7zm0-4V6h2v2H7zm4 8v-2h2v2h-2zm0-4v-2h2v2h-2zm0-4V6h2v2h-2z">
                        </path>
                    </svg>
                    Agrupar Iconos
                </label>
            </div>

            <div class="flex items-center mb-4 space-x-2">
                <input type="checkbox" id="geozoneToggle" class="ml-2" checked>
                <label for="geozoneToggle" class="text-sm font-medium text-gray-700 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <!-- Example Heroicon: solid/map -->
                        <path
                            d="M4.293 6.707a1 1 0 0 1 1.414-1.414l1.5 1.5a9.972 9.972 0 0 1 4.086-.9c.34 0 .677.025 1.01.07a5.978 5.978 0 0 0 1.09-.967A9.95 9.95 0 0 1 14 4c1.1 0 2.141.216 3.104.601a1 1 0 0 1 .491.847v10a1 1 0 0 1-1.212.993A15.978 15.978 0 0 0 14 14.5a15.95 15.95 0 0 0-4.212.547 7.96 7.96 0 0 1-.586-.258A6 6 0 0 0 9 13.91a15.96 15.96 0 0 0-3-.627A1.992 1.992 0 0 0 6 14c-1.1 0-2.141-.216-3.104-.601A1 1 0 0 1 2 12.5V4a1 1 0 0 1 .293-.707z">
                        </path>
                    </svg>
                    Mostrar Geozonas
                </label>
            </div>

            <button id="showRoute"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <!-- Example Heroicon: solid/view-grid -->
                    <path fill-rule="evenodd"
                        d="M5 4a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V4zM4 9a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V9zm-5 5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3zm5 0a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-3z"
                        clip-rule="evenodd"></path>
                </svg>
                <span>Mostrar Recorrido</span>
            </button>

            <div id="loader" class="hidden">
                Cargando...
            </div>
        </div>


        <div id="map"></div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>
    <!-- Leaflet MarkerCluster JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.4.1/leaflet.markercluster.js"></script>
    <!-- Tu propio script -->
    <script src="script.js"></script>
</body>

</html>