
$(document).ready(function () {
  $('.sidenav').sidenav();
  $('.dropdown-trigger').dropdown();
  $('.modal').modal({
    dismissible: true,
    inDuration: 300,
    outDuration: 200,
    startingTop: '4%',
    endingTop: '10%'
  });

  $('select').formSelect();
  $('.datepicker').datepicker({
    format: 'yyyy-mm-dd'
  });
  $('.modal').modal();

  $('#loadAlertas').on('click', function (e) {
    e.preventDefault();
    loadAlertashow();
  });

  $(document).on('submit', '#filtroFechaForm', function (e) {
    e.preventDefault();
    loadAlertashow();
  });

  $(document).on('click', '#botonReset', function () {
    resetFilters();
  });

  $(document).on('click', '#descargarDatos', function () {
    var fechaFiltro = $('#fechaFiltro').val();
    var padronFiltro = $('#padronFiltro').val();
    var tipoAlertaFiltro = $('#tipoAlertaFiltro').val();
    if (fechaFiltro || padronFiltro || tipoAlertaFiltro) {
      window.location.href = 'reportes/descargar.php?fechaFiltro=' + fechaFiltro + '&padronFiltro=' + padronFiltro + '&tipoAlertaFiltro=' + tipoAlertaFiltro;
      resetFilters();
    } else {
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
      success: function (data) {
        $('#alertasModal .modal-content').html(data);
        $('#alertasModal').modal('open');
        loadOptionsToSelect2('reportes/gps.php', '#alertasModal #padronFiltro');
        $('#alertasModal select').formSelect();
        $('.datepicker').datepicker();
        $('.datepicker').datepicker({
          format: 'yyyy-mm-dd'
        });
      },
      error: function (jqXHR, textStatus, errorThrown) {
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

  $('#loadReportes').on('click', function (e) {
    e.preventDefault();
    $.ajax({
      url: 'reportes/recorrido.php',
      method: 'GET',
      success: function (data) {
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

        $('#verMapa').click(function () {
          var gpsValue = $('#gps').val();
          var fechaInicio = combineDateTime('#fechaInicioDate', '#fechaInicioTime');
          var fechaFin = combineDateTime('#fechaFinDate', '#fechaFinTime');
          var ruta = "reportes/ver_mapa.php?unitID=" + gpsValue + "&time=" + fechaInicio + "&time2=" + fechaFin;
          window.open(ruta, "_blank");
        });
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log("Error al cargar los reportes: " + textStatus, errorThrown);
      }
    });
  });

  $('#verEstadoConexion').click(function () {
    $.ajax({
      url: 'reportes/estado_conexion.php',
      method: 'GET',
      success: function (data) {
        $('#reportesModal .modal-content').html(data);
      },
      error: function (error) {
        M.toast({
          html: 'Error al cargar el reporte de estado',
          classes: 'red'
        });
      }
    });
  });

  $(document).on('click', '.quick-time-select', function (e) {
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

    $('#fechaInicioDate').val(formatDate(startDate));
    $('#fechaInicioTime').val(formatTime(startDate));
    $('#fechaFinDate').val(formatDate(endDate));
    $('#fechaFinTime').val(formatTime(endDate));

    M.updateTextFields();
    $('.datepicker').datepicker('setDate', startDate);
    $('.timepicker').timepicker('setTime', startDate);
  });

  function formatDate(date) {
    return ('0' + (date.getMonth() + 1)).slice(-2) + '/' + ('0' + date.getDate()).slice(-2) + '/' + date.getFullYear();
  }

  function formatTime(date) {
    return ('0' + date.getHours()).slice(-2) + ':' + ('0' + date.getMinutes()).slice(-2);
  }

  $('#loadMensajes').on('click', function (e) {
    e.preventDefault();
    $.ajax({
      url: 'reportes/mensajes.php',
      method: 'GET',
      success: function (data) {
        $('#mensajesModal .modal-content').html(data);
        $('#mensajesModal').modal('open');
        loadOptionsToSelect2('reportes/gps.php', '#mensajesModal #gps');
        M.updateTextFields();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log("Error al cargar Mes: " + textStatus, errorThrown);
      }
    });
  });

  $(document).on('click', '#botonEnviarEnModal', function () {
    var idvehiculo = $('#mensajesModal #gps').val();
    var mensaje = $('#mensajesModal textarea[name="mensaje"]').val();

    $.ajax({
      url: 'reportes/guardarMensaje.php',
      method: 'POST',
      data: {
        idvehiculo: idvehiculo,
        mensaje: mensaje
      },
      success: function (response) {
        console.log(response);
        M.toast({
          html: 'Mensaje guardado con �xito',
          classes: 'rounded'
        });
        $('#mensajesModal').modal('close');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log("Error al guardar el mensaje: " + textStatus, errorThrown);
      }
    });
  });

  function loadOptionsToSelect(url, selectId) {
    var $select = $(selectId);

    $.getJSON(url)
      .done(function (data) {
        console.log("Data received:", data);
        $select.empty();

        data.forEach(function (item) {
          $select.append($('<option>', {
            value: item.idgps,
            text: item.padron
          }));
        });

        $select.formSelect();
      })
      .fail(function (jqxhr, textStatus, error) {
        var err = "Request Failed: " + textStatus + ", " + error;
        console.error(err);
      });
  }

  function loadOptionsToSelect2(url, selectId) {
    var $select = $(selectId);

    $.getJSON(url)
      .done(function (data) {
        console.log("Data received:", data);
        $select.empty();

        $select.append($('<option>', {
          value: '',
          text: 'Seleccione una opci�n'
        }));

        data.forEach(function (item) {
          $select.append($('<option>', {
            value: item.idvehiculo,
            text: item.padron
          }));
        });

        $select.formSelect();
      })
      .fail(function (jqxhr, textStatus, error) {
        var err = "Request Failed: " + textStatus + ", " + error;
        console.error(err);
      });
  }
});

// Speech functionality
let speechEnabled = false;

$(document).ready(function () {
  $('#enableSpeech').on('click', function () {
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
      success: function (alertas) {
        alertas.forEach(alerta => {
          const textoAlerta = `${alerta.descripcion_alerta}-(${alerta.padron})`;
          const alertHtml = $(`<div class="alerta">
                                          <p>${textoAlerta}</p>
                                          <button class="close-alert btn-small red">
                                            <i class="material-icons">close</i>
                                          </button>
                                    </div>`);

          $('#alertasContainer').prepend(alertHtml);

          alertHtml.find('.close-alert').on('click', function () {
            $(this).parent('.alerta').remove();
          });

          setTimeout(() => alertHtml.fadeOut(300, function () {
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

  setInterval(loadAlertas, 10000);
});
