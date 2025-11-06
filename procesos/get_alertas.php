<?php
header("Content-Type: text/html; charset=utf-8");
include 'cn.php';
$rs = mysql_query("SELECT
  aler.idAlerta as codalerta,
  ve.padron AS padron,
  ve.idgps AS gps,
  aler.statusCode AS codigo_alerta,
  CASE
    WHEN statusCode=61968
    THEN 'Fuera de Ruta'
    WHEN statusCode!=61968 && speedKPH>=40
    THEN 'Exceso de Velocidad'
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
AND ve.idruta='08'
ORDER BY fecha_alerta DESC
LIMIT 0,500");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);
?>
