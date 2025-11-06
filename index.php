<?php
session_start();
include_once("seguridad.php");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Plataforma Monitoreo</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <link href="https://unpkg.com/tabulator-tables@5.1.0/dist/css/tabulator.min.css" rel="stylesheet">
  <script type="text/javascript" src="https://unpkg.com/tabulator-tables@5.1.0/dist/js/tabulator.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    /* Variables CSS para consistencia */
    :root {
      --primary-color: #00695c;
      --primary-dark: #004d40;
      --primary-light: #4db6ac;
      --accent-color: #ff9800;
      --text-light: rgba(255, 255, 255, 0.9);
      --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.1);
      --shadow-medium: 0 4px 16px rgba(0, 0, 0, 0.15);
      --shadow-heavy: 0 8px 32px rgba(0, 0, 0, 0.2);
      --border-radius: 8px;
      --border-radius-large: 12px;
    }

    /* Mejoras para la navegación principal */
    nav.teal {
      background: linear-gradient(135deg, #00695c 0%, #004d40 100%);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Efectos mejorados para elementos de navegación */
    .nav-wrapper ul li a {
      color: white;
      font-weight: 500;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    .nav-wrapper ul li a::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: #4db6ac;
      transition: width 0.3s ease;
    }

    .nav-wrapper ul li a:hover::before {
      width: 100%;
    }

    .nav-wrapper ul li a:hover {
      background-color: rgba(255, 255, 255, 0.15);
      transform: translateY(-1px);
    }

    .nav-wrapper ul li a i {
      margin-right: 8px;
    }

    /* Mejora del logo */
    nav .brand-logo {
      position: relative;
      margin-left: 20px;
      font-size: 1.8rem;
      text-transform: uppercase;
      white-space: nowrap;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    /* Mejoras para dropdowns */
    .dropdown-content {
      background: linear-gradient(135deg, #004d40 0%, #00695c 100%);
      border-radius: var(--border-radius-large);
      overflow: hidden;
      box-shadow: var(--shadow-heavy);
      border: 1px solid rgba(255, 255, 255, 0.1);
      min-width: 200px;
    }

    .dropdown-content li > a {
      color: var(--text-light) !important;
      padding: 12px 20px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dropdown-content li > a:hover {
      background-color: rgba(255, 255, 255, 0.15);
      transform: translateX(5px);
    }

    /* Mejoras para menú móvil */
    .sidenav {
      background: linear-gradient(180deg, #004d40 0%, #00695c 100%);
      box-shadow: var(--shadow-heavy);
    }

    .sidenav li > a {
      color: var(--text-light) !important;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }

    .sidenav li > a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-left-color: var(--accent-color);
      padding-left: 25px;
    }

    /* Contenedor de alertas mejorado */
    #alertasContainer {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1000;
      max-width: 400px;
    }

    /* Diseño mejorado para alertas */
    #alertasContainer .alerta {
      background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
      color: white;
      padding: 16px 20px;
      border-radius: 12px;
      margin-bottom: 12px;
      box-shadow: 0 8px 16px rgba(211, 47, 47, 0.3);
      display: flex;
      justify-content: space-between;
      align-items: center;
      animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border-left: 4px solid #ff9800;
      position: relative;
      overflow: hidden;
    }

    #alertasContainer .alerta::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transform: translateX(-100%);
      animation: shimmer 2s infinite;
    }

    /* Animaciones para alertas */
    @keyframes slideInRight {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes shimmer {
      0% {
        transform: translateX(-100%);
      }
      100% {
        transform: translateX(100%);
      }
    }

    /* Botón de cerrar mejorado */
    #alertasContainer .alerta .close-alert {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    #alertasContainer .alerta .close-alert:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: rotate(90deg);
    }

    #alertasContainer .alerta .close-alert i {
      cursor: pointer;
      font-size: 18px;
    }

    /* Ajustes de iconos */
    .material-icons {
      vertical-align: middle;
    }

    /* Mejoras para modales en desktop */
    @media only screen and (min-width: 993px) {
      .modal {
        width: 90%;
        max-width: 1200px;
        max-height: 90vh;
        height: auto;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }
      
      .modal.open {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
      
      .modal-content {
        padding: 30px;
        max-height: calc(90vh - 120px);
        overflow-y: auto;
      }
      
      .modal-footer {
        background: linear-gradient(to right, #f5f5f5, #eeeeee);
        padding: 20px 30px;
        border-top: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      /* Overlay mejorado */
      .modal-overlay {
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
      }

      /* Espaciado alrededor del ícono del botón Cerrar */
      .modal-footer .btn i.material-icons {
        margin-right: 10px;
      }

      .close-btn {
        position: fixed;
        top: 10px;
        right: 10px;
        z-index: 1000;
      }

      .pagination li {
        display: inline-block;
        padding: 5px;
      }
    }

    /* Mejoras para botones */
    .btn, .btn-large {
      border-radius: var(--border-radius);
      text-transform: none;
      font-weight: 500;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: var(--shadow-light);
    }

    .btn:hover, .btn-large:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-medium);
    }

    /* Mejoras para el iframe principal */
    iframe {
      border: none;
      background: #f5f5f5;
      border-radius: var(--border-radius-large);
      margin: 10px;
      box-shadow: var(--shadow-light);
    }

    /* Footer mejorado */
    footer.page-footer.teal {
      background: linear-gradient(135deg, #00695c 0%, #004d40 100%);
      margin-top: 0;
      padding-top: 20px;
      box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
    }

    footer.page-footer .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    footer.page-footer .container a {
      color: #4db6ac;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    footer.page-footer .container a:hover {
      color: #80cbc4;
      text-decoration: underline;
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-color);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }
  </style>


</head>

<body>

  <nav class="teal" role="navigation" aria-label="Navegación principal">
    <div class="nav-wrapper container">
      <!-- Brand logo -->
      <a href="#" class="brand-logo" aria-label="Logo de la plataforma">
        <i class="material-icons left">location_on</i>
        <?php echo strtoupper($_SESSION['descusuario']); ?>
      </a>

      <!-- Mobile menu toggle -->
      <a href="#" data-target="mobile-demo" class="sidenav-trigger" aria-label="Abrir menú móvil">
        <i class="material-icons">menu</i>
      </a>

      <!-- Desktop menu -->
      <ul id="nav-mobile" class="right hide-on-med-and-down">
        <?php if ($_SESSION['nivel'] == "2") { ?>
          <li><a href="#" aria-label="Ir a página principal"><i class="material-icons left">dashboard</i>Principal</a></li>
        <?php } ?>
        <li><a href="#alertasModal" class="modal-trigger" id="loadAlertas" aria-label="Ver alertas">
            <i class="material-icons left">notifications</i>Alertas</a></li>
        <li><a href="#reportesModal" class="modal-trigger" id="loadReportes" aria-label="Ver reportes">
            <i class="material-icons left">bar_chart</i>Reportes</a></li>
        <li><a href="multi.php" aria-label="Ir a multi vista">
            <i class="material-icons left">view_list</i>Multi Vista</a>
        </li>

        <li><a href="reproductor.php" aria-label="Ir al reproductor">
            <i class="material-icons left">replay</i>Reproductor</a>
        </li>

        <li><a href="javascript:void(0)" class="dropdown-trigger" data-target="dropdown-user" aria-label="Menú de usuario">
            <i class="material-icons left">account_circle</i><?php echo strtoupper($_SESSION['nomusuario']); ?></a>
        </li>
      </ul>

      <!-- Mobile menu structure -->
      <ul class="sidenav" id="mobile-demo">
        <?php if ($_SESSION['nivel'] == "2") { ?>
          <li><a href="#" aria-label="Ir a página principal"><i class="material-icons left">dashboard</i>Principal</a></li>
        <?php } ?>
        <li><a href="#alertasModal" class="modal-trigger" id="loadAlertas" aria-label="Ver alertas">
            <i class="material-icons left">notifications</i>Alertas</a></li>
        <li><a href="#reportesModal" class="modal-trigger" id="loadReportes" aria-label="Ver reportes">
            <i class="material-icons left">bar_chart</i>Reportes</a></li>
        <li><a href="multi.php" aria-label="Ir a mensajes">
            <i class="material-icons left">message</i>Mensajes</a></li>
        <li><a id="enableSpeech" class="btn waves-effect waves-light" aria-label="Habilitar voz">
            <i class="material-icons left">volume_up</i>Habilitar Voz</a></li>
        <li><a href="logout.php" aria-label="Cerrar sesión">
            <i class="material-icons left">exit_to_app</i>Salir</a></li>
      </ul>

      <!-- User dropdown menu -->
      <ul id="dropdown-user" class="dropdown-content">
        <li><a href="logout.php" aria-label="Cerrar sesión">
            <i class="material-icons left">exit_to_app</i>Salir</a></li>
      </ul>
    </div>
  </nav>


  <!-- Main Content -->
  <iframe scrolling="no" frameborder="0" src="monitoreo.php" style="width:100%;height:100vh;"></iframe>
  <div id="alertasContainer"> </div>

  <!-- Footer -->
  <footer class="page-footer teal" role="contentinfo">
    <div class="container">
      <div class="footer-info">
        <span>Copyright &copy; 2024</span>
        <span><a href="http://smartindustrype.com/" target="_blank" rel="noopener">Smart Industry</a></span>
        <span>Todos los derechos reservados</span>
      </div>
      <div class="footer-links">
        <a href="#" aria-label="Política de privacidad">Privacidad</a>
        <a href="#" aria-label="Términos de servicio">Términos</a>
        <a href="#" aria-label="Contacto">Contacto</a>
      </div>
    </div>
  </footer>

  <script>
    $(document).ready(function() {

      // Inicialización de componentes de Materialize
      $('.sidenav').sidenav();
      $('.dropdown-trigger').dropdown();
      $('.modal').modal({
        dismissible: true, // Permitir cerrar el modal al hacer clic fuera
        inDuration: 300, // Duración de la animación de entrada
        outDuration: 200, // Duración de la animación de salida
        startingTop: '4%', // Posición inicial desde arriba cuando se abre
        endingTop: '10%' // Posición final desde arriba cuando se cierra
      });

      $('select').formSelect();
      $('.datepicker').datepicker({
        format: 'yyyy-mm-dd'
      });
      $('.modal').modal();

      $('#loadAlertas').on('click', function(e) {
        e.preventDefault();
        loadAlertashow();
      });

      $(document).on('submit', '#filtroFechaForm', function(e) {
        e.preventDefault();
        loadAlertashow();
      });

      $(document).on('click', '#botonReset', function() {
        resetFilters();
      });

      $(document).on('click', '#descargarDatos', function() {
        var fechaFiltro = $('#fechaFiltro').val();
        var padronFiltro = $('#padronFiltro').val();
        var tipoAlertaFiltro = $('#tipoAlertaFiltro').val();
        // Verifica si al menos uno de los filtros tiene un valor
        if (fechaFiltro || padronFiltro || tipoAlertaFiltro) {
          // Si al menos un filtro está seleccionado, procede con la descarga
          window.location.href = 'reportes/descargar.php?fechaFiltro=' + fechaFiltro + '&padronFiltro=' + padronFiltro + '&tipoAlertaFiltro=' + tipoAlertaFiltro;
          resetFilters();
        } else {
          // Si no hay filtros seleccionados, muestra un mensaje de alerta
          alert("Por favor, selecciona al menos un criterio de filtro antes de descargar los datos.");
        }
      });


      function loadAlertashow() {
        var fechaRaw = $('#fechaFiltro').val();
        var padronFiltro = $('#padronFiltro').val();
        var tipoAlertaFiltro = $('#tipoAlertaFiltro').val();

        $.ajax({
          url: 'reportes/alertas.php',
          method: 'GET',
          data: {
            fechaFiltro: fechaRaw,
            padronFiltro: padronFiltro,
            tipoAlertaFiltro: tipoAlertaFiltro
          },
          success: function(data) {
            $('#alertasModal .modal-content').html(data);
            $('#alertasModal').modal('open');
            loadOptionsToSelect2('reportes/gps.php', '#alertasModal #padronFiltro');
            $('#alertasModal select').formSelect();
            $('.datepicker').datepicker();
            $('.datepicker').datepicker({
              format: 'yyyy-mm-dd'
            });
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.log("Error al cargar las alertas: " + textStatus, errorThrown);
          }
        });

      }



      function resetFilters() {
        $('#fechaFiltro').val('');
        $('#padronFiltro').val('');
        $('#tipoAlertaFiltro').val('');

        $('#padronFiltro').formSelect();
        $('#tipoAlertaFiltro').formSelect();
        $('.datepicker').datepicker({
          format: 'yyyy-mm-dd'
        });
        loadAlertashow();
      }



      // Manejador de clic para cargar los reportes
      $('#loadReportes').on('click', function(e) {
        e.preventDefault();
        $.ajax({
          url: 'reportes/recorrido.php', // URL correcta al archivo PHP para reportes
          method: 'GET',
          success: function(data) {

            $('#reportesModal .modal-content').html(data);
            $('#reportesModal').modal('open');
            loadOptionsToSelect('reportes/gps.php', '#reportesModal #gps');

            $('#reportesModal select').formSelect();
            $('.datepicker').datepicker({
              format: 'mm/dd/yyyy'
            });
            $('.timepicker').timepicker({
              twelveHour: false
            });

            $('select').formSelect();

            function combineDateTime(dateSelector, timeSelector) {
              const date = $(dateSelector).val();
              const time = $(timeSelector).val();
              return date + ' ' + time;
            }

            $('#verMapa').click(function() {

              var gpsValue = $('#gps').val();
              var fechaInicio = combineDateTime('#fechaInicioDate', '#fechaInicioTime');
              var fechaFin = combineDateTime('#fechaFinDate', '#fechaFinTime');
              var ruta = "reportes/ver_mapa.php?unitID=" + gpsValue + "&time=" + fechaInicio + "&time2=" + fechaFin;
              window.open(ruta, "_blank");
            });

          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.log("Error al cargar los reportes: " + textStatus, errorThrown);
          }
        });

      });


      $('#verEstadoConexion').click(function() {
        $.ajax({
          url: 'reportes/estado_conexion.php',
          method: 'GET',
          success: function(data) {
            $('#reportesModal .modal-content').html(data);
          },
          error: function(error) {
            M.toast({
              html: 'Error al cargar el reporte de estado',
              classes: 'red'
            });
          }
        });
      });

      ///$(document).on('click', '#descargarDatos', function() {

      $(document).on('click', '.quick-time-select', function(e) {
        e.preventDefault();

        var hours = $(this).data('hours') || 0;
        var days = $(this).data('days') || 0;

        var endDate = new Date();
        var startDate = new Date();

        if (hours) {
          startDate.setHours(endDate.getHours() - hours);
        }

        if (days) {
          startDate.setDate(endDate.getDate() - days);
        }

        // Establecer valores en los campos de fecha y hora
        $('#fechaInicioDate').val(formatDate(startDate));
        $('#fechaInicioTime').val(formatTime(startDate));
        $('#fechaFinDate').val(formatDate(endDate));
        $('#fechaFinTime').val(formatTime(endDate));

        // Actualizar los componentes de Materialize
        M.updateTextFields();
        $('.datepicker').datepicker('setDate', startDate);
        $('.timepicker').timepicker('setTime', startDate);
      });

      // Funciones para formatear fecha y hora
      function formatDate(date) {
        // Formato de fecha para Materialize Datepicker
        return ('0' + (date.getMonth() + 1)).slice(-2) + '/' + ('0' + date.getDate()).slice(-2) + '/' + date.getFullYear();
      }

      function formatTime(date) {
        // Formato de hora para Materialize Timepicker (24 horas)
        return ('0' + date.getHours()).slice(-2) + ':' + ('0' + date.getMinutes()).slice(-2);
      }




      function loadOptionsToSelect(url, selectId) {
        var $select = $(selectId);

        $.getJSON(url)
          .done(function(data) {
            console.log("Data received:", data);
            $select.empty();

            data.forEach(function(item) {
              $select.append($('<option>', {
                value: item.idgps,
                text: item.padron
              }));
            });

            $select.formSelect();
          })
          .fail(function(jqxhr, textStatus, error) {
            var err = "Request Failed: " + textStatus + ", " + error;
            console.error(err);
            // Opcional: mostrar un mensaje al usuario aquí
          });
      }

      function loadOptionsToSelect2(url, selectId) {
        var $select = $(selectId);

        $.getJSON(url)
          .done(function(data) {
            console.log("Data received:", data);
            $select.empty();

            // Añade aquí la opción vacía
            $select.append($('<option>', {
              value: '',
              text: 'Seleccione una opción' // Puedes dejar este texto en blanco si prefieres
            }));

            // Añadir las opciones recibidas del servidor
            data.forEach(function(item) {
              $select.append($('<option>', {
                value: item.idvehiculo,
                text: item.padron
              }));
            });

            $select.formSelect(); // Re-inicializa el componente de Materialize
          })
          .fail(function(jqxhr, textStatus, error) {
            var err = "Request Failed: " + textStatus + ", " + error;
            console.error(err);
            // Opcional: mostrar un mensaje al usuario aquí
          });
      }



    });
  </script>




  <script>
    let speechEnabled = false;

    $(document).ready(function() {
      $('#enableSpeech').on('click', function() {
        speechEnabled = true;
        if ('speechSynthesis' in window) {
          window.speechSynthesis.speak(new SpeechSynthesisUtterance('Voz activada'));
        }
      });

      function loadAlertas() {
        $.ajax({
          url: 'reportes/fetchAndUpdateAlertas.php',
          method: 'GET',
          dataType: 'json',
          success: function(alertas) {
            alertas.forEach(alerta => {
              const textoAlerta = `${alerta.descripcion_alerta}-(${alerta.padron})`;
              const alertHtml = $(`<div class="alerta" style="background-color: red; color: white; padding: 10px; margin-bottom: 5px;">
                                              <p>${textoAlerta}</p>
                                              <button class="close-alert btn-small red"><i class="material-icons">close</i></button>
                                        </div>`);
              $('#alertasContainer').prepend(alertHtml);

              alertHtml.find('.close-alert').on('click', function() {
                $(this).parent('.alerta').remove();
              });

              setTimeout(() => alertHtml.fadeOut(300, function() {
                $(this).remove();
              }), 10000);

              if (speechEnabled && 'speechSynthesis' in window) {
                var speech = new SpeechSynthesisUtterance(textoAlerta);
                speech.lang = 'es-ES';
                window.speechSynthesis.speak(speech);
              }
            });
          }
        });
      }

      //setInterval(loadAlertas, 10000); // Revisa las alertas cada 10 segundos
    });
  </script>


  <!-- Ventana para Alertas -->
  <div id="alertasModal" class="modal" role="dialog" aria-labelledby="alertasModalTitle" aria-hidden="true">
    <div class="modal-footer">
      <a href="#!" class="modal-close waves-effect waves-light btn teal" aria-label="Cerrar modal de alertas"><i class="material-icons left">close</i>Cerrar</a>
    </div>
    <div class="modal-content">
      <h5 id="alertasModalTitle">Alertas del Sistema</h5>
      <!-- Content from alertas.php will be loaded here -->
    </div>
  </div>


  <div id="reportesModal" class="modal" role="dialog" aria-labelledby="reportesModalTitle" aria-hidden="true">
    <div class="modal-footer">
      <a href="#!" class="modal-close waves-effect waves-light btn teal" aria-label="Cerrar modal de reportes"><i class="material-icons left">close</i>Cerrar</a>
    </div>
    <div class="modal-content">
      <h5 id="reportesModalTitle">Reportes del Sistema</h5>
      <!-- Content from reportes.php will be loaded here -->
    </div>
  </div>

  <div id="mensajesModal" class="modal" role="dialog" aria-labelledby="mensajesModalTitle" aria-hidden="true">
    <div class="modal-footer">
      <a href="#!" class="modal-close waves-effect waves-light btn teal" aria-label="Cerrar modal de mensajes"><i class="material-icons left">close</i>Cerrar</a>
    </div>
    <div class="modal-content">
      <h5 id="mensajesModalTitle">Mensajes del Sistema</h5>
      <!-- Content from reportes.php will be loaded here -->
    </div>
  </div>


</body>

</html>