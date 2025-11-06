<?php
session_start();
function fetchAlertas() {

    $DATABASE_HOST = '45.77.202.56';
    $DATABASE_USER = 'root'; 
    $DATABASE_PASS = 'df02489cdda24fcda99e28baab8a4196';
    $DATABASE_NAME = 'gts';

 
	if (isset($_SESSION['idruta'])) {
		$idruta =$_SESSION['idruta'];
	} 
	else 
	{
			exit('La ruta no esta definida!');
	}

	
    $conn = new mysqli($DATABASE_HOST, $DATABASE_USER,$DATABASE_PASS, $DATABASE_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT
	aler.idAlerta AS codalerta,
	ve.padron AS padron,
	ve.idvehiculo,
	ve.idgps AS gps,
	aler.statusCode AS codigo_alerta,
	CASE WHEN aler.statusCode = 61968 THEN 'F.RUTA' WHEN aler.statusCode = 7000 THEN 'GRIFO' WHEN aler.statusCode = 12100 THEN 'ATU' WHEN aler.statusCode = 12300 THEN 'MENSAJE' WHEN aler.statusCode = 12400 THEN 'LLAMADA' WHEN aler.statusCode = 12500 THEN 'CORRETEO' WHEN aler.statusCode = 12600 THEN 'CERRAR' END AS descripcion_alerta,
	aler.geozoneID AS geozona,
	aler.latitude AS latitud,
	aler.longitude AS longitud,
	aler.fechaInsercion AS fecha_alerta,
	aler.speedKPH AS velocidad,
	ADDTIME(
		aler.fechaInsercion, '-00:01:00'
	) AS fecha_inicio,
	ADDTIME(aler.fechaInsercion, '00:01:00') AS fecha_fin,
	aler.estado AS estado,
	IF(
		aler.estado = 0, 'No Revisado', 'Revisado'
	) AS estado_alerta
FROM
	tblalertas aler
	JOIN tblvehiculo AS ve ON aler.deviceID = ve.idgps
WHERE
	ve.idruta in('24','25')
	AND  aler.statusCode IN (61968,7000,12100,12300,12400,12500,12600)
	AND aler.estado = 0
ORDER BY
	aler.idAlerta DESC
LIMIT
	10";


$result = $conn->query($sql);
if (!$result) {
        //echo "Error en la consulta: " . $conn->error;
        exit;
}

    $alertas = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $alertas[] = $row;
        }
        updateAlertas($conn, array_column($alertas, 'codalerta'));
    }

    //print_r($alertas);
    $conn->close();
    return $alertas;
}

function updateAlertas($conn, $ids) {
    $idList = implode(',', $ids);
    $sql = "UPDATE tblalertas SET estado = 1 WHERE idAlerta IN ($idList)";
    //echo $sql;
    $conn->query($sql);
}

echo json_encode(fetchAlertas());
