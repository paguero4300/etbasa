<!-- navbar.php -->
<nav class="bg-blue-600 shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo o nombre del sitio web -->
            <a href="index.php" class="flex items-center text-white text-2xl font-bold tracking-wider hover:text-blue-300 transition duration-300 space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
                <span>Inicio</span>
            </a>
            
            <!-- Opciones del navbar -->
            <div class="flex space-x-4">
                <a href="mapa.php" class="flex items-center text-white text-lg hover:text-blue-300 transition duration-300 space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M6 1a1 1 0 00-1 1v15.293l-1.293-1.292a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L7 17.293V2a1 1 0 00-1-1z" clip-rule="evenodd" />
                      <path fill-rule="evenodd" d="M13 1a1 1 0 00-1 1v15.293l-1.293-1.292a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L14 17.293V2a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    En vivo
                </a>
                <a href="geozona.php" class="flex items-center text-white text-lg hover:text-blue-300 transition duration-300 space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M2.293 9.293a1 1 0 011.414 0L10 15.586l6.293-6.293a1 1 0 111.414 1.414l-7 7a1 1 0 01-1.414 0l-7-7a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                    Geozonas
                </a>
                <a href="recorrido.php" class="flex items-center text-white text-lg hover:text-blue-300 transition duration-300 space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path d="M12 6V4a1 1 0 00-1-1H3a1 1 0 00-1 1v12a1 1 0 001 1h2v-2H4V5h6v1a1 1 0 001 1h8a1 1 0 001-1V4a1 1 0 00-1-1h-6zM4 15v1h2v-1H4zm2-12v9h8V3H6zm8 12v2h2a1 1 0 001-1v-1h-3z" />
                    </svg>
                    Recorrido
                </a>
            </div>
        </div>
    </div>
</nav>
