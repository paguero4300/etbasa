<?php
session_start();
include_once '../../php/dbconnect.php';
$idruta=$_SESSION['idruta'];

$sql="SELECT
  aler.idAlerta as codalerta,
  ve.padron AS padron,
  ve.idgps AS gps,
  aler.statusCode AS codigo_alerta,
  CASE
    WHEN aler.statusCode=61968
    THEN 'Fuera de Ruta'
  END
   AS descripcion_alerta,
  aler.geozoneID AS geozona,
  aler.latitude AS latitud,
  aler.longitude AS longitud,
  aler.fechaInsercion AS fecha_alerta,
  aler.speedKPH AS velocidad,
  ADDTIME(
    aler.fechaInsercion,
    '-00:01:00'
  ) AS fecha_inicio,
  ADDTIME(aler.fechaInsercion, '00:01:00') AS fecha_fin,
  aler.estado as estado,
  IF (
    aler.estado = 0,
    'No Revisado',
    'Revisado'
  ) AS estado_alerta
FROM
  tblalertas aler,
  tblvehiculo AS ve
WHERE aler.deviceID = ve.idgps
AND ve.idruta='$idruta'
AND aler.statusCode=61968
ORDER BY fecha_alerta DESC
LIMIT 0,500";
$rs = mysqli_query($con,$sql);

$items = array();
while ($row = mysqli_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);
?>
