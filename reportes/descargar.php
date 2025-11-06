<?php
session_start();
include_once '../php/dbconnect.php';
$idruta = $_SESSION['idruta'];
$fechaFiltro = $_GET['fechaFiltro'] ?? null;
$padronFiltro = $_GET['padronFiltro'] ?? null;
$tipoAlertaFiltro = $_GET['tipoAlertaFiltro'] ?? null;

$additionalCondition = "";

if ($fechaFiltro) {
    $additionalCondition = " AND DATE(aler.fechaInsercion) = DATE('$fechaFiltro') ";
}

if ($padronFiltro) {
    $additionalCondition .= " AND ve.idvehiculo LIKE '%$padronFiltro%'";
}
if ($tipoAlertaFiltro) {
    $additionalCondition .= " AND aler.statusCode = '$tipoAlertaFiltro'";
}

// Aquí tu consulta SQL, similar a la que usas para mostrar los datos filtrados
$query = "SELECT
aler.idAlerta AS codalerta,
ve.padron AS padron,
ve.idgps AS gps,
aler.statusCode AS codigo_alerta,
CASE 
        WHEN aler.statusCode=61968 THEN 'F.RUTA'
        WHEN aler.statusCode=7000 THEN 'GRIFO'
        WHEN aler.statusCode=12100 THEN 'ATU'
        WHEN aler.statusCode=12300 THEN 'MENSAJE'
        WHEN aler.statusCode=12400 THEN 'LLAMADA'
        WHEN aler.statusCode=12500 THEN 'CORRETEO'
        WHEN aler.statusCode=12600 THEN 'CERRAR'
END AS descripcion_alerta,
aler.geozoneID AS geozona,
aler.latitude AS latitud,
aler.longitude AS longitud,
aler.fechaInsercion AS fecha_alerta,
aler.speedKPH AS velocidad, 
ADDTIME(aler.fechaInsercion, '-00:01:00') AS fecha_inicio, 
ADDTIME(aler.fechaInsercion, '00:01:00') AS fecha_fin,
aler.estado AS estado,
IF(aler.estado = 0, 'No Revisado', 'Revisado') AS estado_alerta
FROM
tblalertas aler
JOIN
tblvehiculo AS ve ON aler.deviceID = ve.idgps
WHERE 
ve.idruta =$idruta 
AND (
            aler.statusCode = 61968 OR 
            aler.statusCode= 7000 OR
            aler.statusCode= 12100 OR
            aler.statusCode= 12300 OR
            aler.statusCode= 12400 OR
            aler.statusCode= 12500 OR
            aler.statusCode= 12600 

    )
$additionalCondition 

ORDER BY
aler.idAlerta DESC
LIMIT
0,5000";

$result = $conexion->query($query);

// Configurar headers para descargar el archivo
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=datos.csv');

// Crear un archivo CSV de salida
$output = fopen('php://output', 'w');

// Encabezados del CSV (ajustar según tus datos)
fputcsv($output, array('PADRON', 'FECHA ALERTA', 'DESCRIPCION','VELOCIDAD','ESTADO'));

// Bucle a través de los registros de la base de datos
while ($row = mysqli_fetch_assoc($result)) {
    // Crear un arreglo solo con los datos deseados
    $linea = array(
        $row['padron'],
        $row['fecha_alerta'],
        $row['descripcion_alerta'],
        $row['velocidad'],
        $row['estado_alerta']
    );
    fputcsv($output, $linea);
}

fclose($output);
exit();