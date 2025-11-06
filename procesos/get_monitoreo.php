<?php
header("Content-Type: text/html; charset=utf-8");
include 'cn.php';
$rs = mysql_query("select v.placa,v.padron,dev.simPhoneNumber as chip,
FROM_UNIXTIME(u.timestamp) as fec_hora,
IF(ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0)>60,
'Desconectado','Conectado') as estado,
ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0) as time_min ,
u.speedKPH as velocidad,
dev.deviceCode AS equipo,
v.uf_trabajo AS fecha_trabajo
from tblvehiculo v ,tbl_ultimo_gps u,Device dev
where v.idgps=u.deviceID
and v.idgps=dev.deviceID
and u.accountID='milenium'
and v.idruta='08'
and v.estado=1
and v.eliminado=1
order by time_min DESC;");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);
?>
