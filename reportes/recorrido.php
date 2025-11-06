<!-- Contenedor principal -->
<div class="container section">
    <div class="row">
        <!-- TABS -->
        <div class="col s12">
            <ul class="tabs tabs-fixed-width z-depth-1">
                <li class="tab col s6">
                    <a class="active" href="#recorrido">
                        <i class="fas fa-route"></i> Recorrido
                    </a>
                </li>
                <li class="tab col s6">
                    <a href="#estado">
                        <i class="fas fa-signal"></i> Estado Conexión
                    </a>
                </li>
            </ul>
        </div>

        <!-- PESTAÑA: RECORRIDO -->
        <div id="recorrido" class="col s12">
            <div class="card z-depth-3">
                <div class="card-content">
                    <span class="card-title">
                        <i class="fas fa-car-side"></i> Seleccionar Vehículo y Rango de Tiempo
                    </span>

                    <!-- Fila para Selección de Vehículo -->
                    <div class="row">
                        <div class="input-field col s12 m6">
                            <select name="gps" id="gps">
                                <!-- Las opciones se cargarán aquí vía JS -->
                            </select>
                            <label for="gps"><i class="fas fa-car"></i> Elegir Vehículo</label>
                        </div>
                    </div>

                    <!-- Fila para Fechas y Horas -->
                    <div class="row">
                        <div class="input-field col s6 m3">
                            <input type="text" class="datepicker" id="fechaInicioDate" name="fechaInicioDate" required>
                            <label for="fechaInicioDate"><i class="fas fa-calendar-alt"></i> Fecha Inicio</label>
                        </div>
                        <div class="input-field col s6 m3">
                            <input type="text" class="timepicker" id="fechaInicioTime" name="fechaInicioTime" required>
                            <label for="fechaInicioTime"><i class="fas fa-clock"></i> Hora Inicio</label>
                        </div>
                        <div class="input-field col s6 m3">
                            <input type="text" class="datepicker" id="fechaFinDate" name="fechaFinDate" required>
                            <label for="fechaFinDate"><i class="fas fa-calendar-alt"></i> Fecha Fin</label>
                        </div>
                        <div class="input-field col s6 m3">
                            <input type="text" class="timepicker" id="fechaFinTime" name="fechaFinTime" required>
                            <label for="fechaFinTime"><i class="fas fa-clock"></i> Hora Fin</label>
                        </div>
                    </div>

                    <!-- Botones rápidos: Hace 1 hora, 5 horas, ayer -->
                    <div class="row botones-rapidos">
                        <div class="col s12 center-align">
                            <a href="#" class="quick-time-select waves-effect waves-light btn blue lighten-2 custom-btn" data-hours="1">
                                <i class="fas fa-hourglass-start"></i> Hace 1 Hora
                            </a>
                            <a href="#" class="quick-time-select waves-effect waves-light btn green lighten-2 custom-btn" data-hours="5">
                                <i class="fas fa-hourglass-half"></i> Hace 5 Horas
                            </a>
                            <a href="#" class="quick-time-select waves-effect waves-light btn orange lighten-2 custom-btn" data-days="1">
                                <i class="fas fa-history"></i> Ayer
                            </a>
                        </div>
                    </div>

                    <!-- Botón: Ver en Mapa -->
                    <div class="row botones-accion center-align">
                        <div class="col s12">
                            <a href="javascript:void(0)" class="btn waves-effect waves-light blue" id="verMapa">
                                <i class="fas fa-map-marked-alt"></i> Ver en Mapa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PESTAÑA: ESTADO -->
        <div id="estado" class="col s12">
            <div class="card z-depth-3">
                <div class="card-content">
                    <span class="card-title">
                        <i class="fas fa-wifi"></i> Estado de Conexión
                    </span>
                    <div id="tablaEstado">
                        <!-- La tabla se cargará aquí dinámicamente -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tabs con íconos */
    .tabs a {
        font-weight: bold;
    }

    .tabs a i {
        margin-right: 8px;
    }

    /* Tarjetas con sombra */
    .card {
        border-radius: 8px;
        padding: 16px;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Botones rápidos estilizados */
    .custom-btn {
        font-size: 1rem;
        margin: 8px;
    }

    /* Botones de acción */
    .botones-accion .btn {
        padding: 0 20px;
        font-size: 1.1rem;
    }

    /* Responsividad mejorada */
    @media (max-width: 600px) {
        .card-title {
            font-size: 1.2rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Inicializar componentes Materialize
        $('.tabs').tabs();
        $('.datepicker').datepicker();
        $('.timepicker').timepicker();

        // Cargar estado dinámico
        $('a[href="#estado"]').on('click', function() {
            $.ajax({
                url: 'reportes/estado_conexion.php',
                method: 'GET',
                success: function(data) {
                    $('#tablaEstado').html(data);
                },
                error: function() {
                    M.toast({
                        html: 'Error al cargar el estado de conexión',
                        classes: 'red'
                    });
                }
            });
        });
    });
</script>