<?php
header("Content-Type: text/html; charset=utf-8");
include 'cn.php';
$rs = mysql_query("SELECT ve.padron AS padron,
aler.statusCode AS codigo_alerta, CASE statusCode WHEN 61968 THEN 'Fuera de Ruta' WHEN 63553 THEN 'Boton de panico' END AS descripcion_alerta, 
aler.geozoneID AS geozona,
aler.latitude AS latitud,
aler.longitude AS longitud,
aler.fechaInsercion AS fecha_alerta,
if(aler.estado=0,'No Revisado','Revisado') AS estado_alerta
FROM Alertas aler,tblvehiculo AS ve
WHERE aler.deviceID=ve.idgps
ORDER BY fecha_alerta DESC");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);
?>