<?php
session_start();
include_once '../php/dbconnect.php';

// Filtro de fecha
$fechaFiltro = isset($_GET['fechaFiltro']) ? $_GET['fechaFiltro'] : null;
$additionalCondition = "";

// Condición para filtrar por fecha
if ($fechaFiltro) {
    $additionalCondition .= " AND DATE(fecha_hora_desvio) = DATE('$fechaFiltro') ";
}

// Consulta
$query = "
    SELECT
        id AS codalerta,
        padron,
        placa,
        sentido,
        latitud,
        longitud,
        fecha_hora_desvio AS fecha_alerta,
        estado,
        CASE 
            WHEN estado = 1 THEN 'No Revisado'
            WHEN estado = 0 THEN 'Revisado'
            ELSE 'Desconocido'
        END AS estado_alerta
    FROM tbl_desvios_ruta
    WHERE idruta IN ('24','25')
    $additionalCondition
    ORDER BY fecha_hora_desvio DESC
    LIMIT 400
";

$result = $conexion->query($query);
?>

<!-- Filtro únicamente por fecha -->
<div class="row">
    <div class="col s12">
        <div class="card-panel blue-grey lighten-5">
            <form id="filtroFechaForm" method="GET" action="">
                <div class="row">
                    <div class="input-field col s12 m4 l3">
                        <i class="fa fa-calendar prefix"></i>
                        <input type="text" class="datepicker" id="fechaFiltro" name="fechaFiltro" value="<?php echo htmlentities($fechaFiltro); ?>">
                        <label for="fechaFiltro">Filtrar por Fecha</label>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="col s12 m8 l9">
                        <div class="valign-wrapper" style="height: 65px;">
                            <button type="submit" class="btn waves-effect waves-light blue">
                                <i class="fa fa-search left"></i> Filtrar
                            </button>
                            <button id="descargarDatos" class="btn waves-effect waves-light green darken-2" style="margin-left: 10px;">
                                <i class="fa fa-download left"></i> Descargar
                            </button>
                            <?php if ($fechaFiltro): ?>
                                <a href="reportes/alertas.php" class="btn waves-effect waves-light grey" style="margin-left: 10px;">
                                    <i class="fa fa-times left"></i> Limpiar Filtro
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabla de resultados -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s12 m8">
                        <span class="card-title">
                            <i class="fa fa-exclamation-triangle orange-text"></i>
                            Listado de Alertas
                        </span>
                    </div>
                    <div class="col s12 m4 right-align">
                        <span class="badge blue white-text" style="font-size: 0.9rem;">
                            Total: <?php echo ($result && $result->num_rows > 0) ? $result->num_rows : 0; ?>
                        </span>
                    </div>
                </div>
                
                <div class="responsive-table-wrapper">
                    <table class="highlight responsive-table striped">
                        <thead class="blue-grey lighten-4">
                            <tr>
                                <th class="center-align"><i class="fa fa-hashtag"></i></th>
                                <th><i class="fa fa-id-card"></i> Padron</th>
                                <th><i class="fa fa-car"></i> Placa</th>
                                <th><i class="fa fa-clock"></i> Fecha</th>
                                <th><i class="fa fa-compass"></i> Sentido</th>
                                <th><i class="fa fa-info-circle"></i> Estado</th>
                                <th class="center-align"><i class="fa fa-cogs"></i> Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php $contador = 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr class="<?php echo ($row['estado_alerta'] === 'No Revisado') ? 'orange lighten-5' : ''; ?>">
                                        <td class="center-align"><?php echo $contador++; ?></td>
                                        <td><strong><?= $row['padron'] ?></strong></td>
                                        <td><span class="blue-grey-text text-darken-2"><?= $row['placa'] ?></span></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['fecha_alerta'])) ?></td>
                                        <td><?= $row['sentido'] ?></td>
                                        <td>
                                            <!-- Badges de estado según el valor de estado_alerta -->
                                            <?php if ($row['estado_alerta'] === 'No Revisado'): ?>
                                                <span class="badge orange white-text">
                                                    <i class="fa fa-exclamation-circle"></i> No Revisado
                                                </span>
                                            <?php elseif ($row['estado_alerta'] === 'Revisado'): ?>
                                                <span class="badge green white-text">
                                                    <i class="fa fa-check-circle"></i> Revisado
                                                </span>
                                            <?php else: ?>
                                                <span class="badge grey white-text">
                                                    <i class="fa fa-question-circle"></i> Desconocido
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="center-align">
                                            <button class="btn-small waves-effect waves-light green darken-2 tooltipped"
                                                data-position="top" data-tooltip="Ver en mapa y marcar como revisado"
                                                onclick="actualizarEstadoYVerMapa(
                                                        '<?= $row['codalerta'] ?>',
                                                        '<?= $row['latitud'] ?>',
                                                        '<?= $row['longitud'] ?>',
                                                        '<?= $row['padron'] ?>',
                                                        '<?= $row['fecha_alerta'] ?>'
                                                    );">
                                                <i class="fa fa-map-marker"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="center-align">
                                        <div class="card-panel grey lighten-4">
                                            <i class="fa fa-search fa-2x grey-text"></i>
                                            <p class="grey-text">No se encontraron resultados para los filtros seleccionados</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div> <!-- card-content -->
        </div> <!-- card -->
    </div> <!-- col -->
</div> <!-- row -->

<script>
    // Inicializar los componentes (datepicker, etc.) si usas Materialize
    document.addEventListener('DOMContentLoaded', function() {
        M.AutoInit();
        
        // Inicializar tooltips
        var elems = document.querySelectorAll('.tooltipped');
        M.Tooltip.init(elems);
        
        // Configurar datepicker en español
        var datepickers = document.querySelectorAll('.datepicker');
        M.Datepicker.init(datepickers, {
            format: 'yyyy-mm-dd',
            i18n: {
                months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                weekdays: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                weekdaysShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                weekdaysAbbrev: ['D', 'L', 'M', 'X', 'J', 'V', 'S'],
                today: 'Hoy',
                clear: 'Limpiar',
                done: 'Seleccionar',
                cancel: 'Cancelar'
            }
        });
    });

    // Función para actualizar estado y abrir el mapa
    function actualizarEstadoYVerMapa(idAlerta, latitud, longitud, padron, fecha) {
        let padronStr = padron.toString();
        
        // Mostrar indicador de carga
        M.toast({html: '<i class="fa fa-spinner fa-spin"></i> Actualizando estado...', classes: 'blue'});
        
        $.ajax({
            url: 'reportes/actualizar_estado.php',
            type: 'POST',
            data: {
                idAlerta: idAlerta
            },
            success: function(response) {
                if (response.success) {
                    M.toast({html: '<i class="fa fa-check"></i> Estado actualizado correctamente', classes: 'green'});
                    window.open(
                        `ver_mapa.php?lat=${encodeURIComponent(latitud)}&lng=${encodeURIComponent(longitud)}&padron=${encodeURIComponent(padronStr)}&fecha=${encodeURIComponent(fecha)}`,
                        '_blank'
                    );
                    // Recargar la página después de un breve retraso para mostrar el cambio
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    M.toast({html: '<i class="fa fa-exclamation-triangle"></i> No se pudo actualizar el estado del desvío.', classes: 'orange'});
                }
            },
            error: function() {
                M.toast({html: '<i class="fa fa-times"></i> Error al comunicarse con el servidor.', classes: 'red'});
            }
        });
    }
</script>

<style>
/* Estilos adicionales para mejorar la presentación */
.responsive-table-wrapper {
    overflow-x: auto;
}

.responsive-table {
    min-width: 600px;
}

.card-panel.blue-grey.lighten-5 {
    border-left: 4px solid #607d8b;
}

.badge {
    padding: 5px 10px;
    font-weight: 500;
    border-radius: 12px;
}

.btn-small {
    margin: 2px;
}

tr.orange-lighten-5 {
    border-left: 3px solid #ff9800;
}

thead.blue-grey.lighten-4 th {
    font-weight: 600;
    color: #455a64;
}

.card-title i {
    margin-right: 10px;
}

/* Mejoras para responsive */
@media only screen and (max-width: 992px) {
    .responsive-table {
        font-size: 0.9rem;
    }
    
    .btn-small {
        padding: 0 8px;
        height: 28px;
        line-height: 28px;
    }
}

@media only screen and (max-width: 600px) {
    .responsive-table {
        font-size: 0.8rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 3px 6px;
    }
}
</style>

<?php
$conexion->close();
?>