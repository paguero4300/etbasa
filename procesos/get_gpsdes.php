<?php
header("Content-Type: text/html; charset=utf-8");
include 'cn.php';
$rs = mysql_query("SELECT
DISTINCT(viaje.idvehiculo) as vehiculo,
UPPER(vehiculo.padron) AS padron,
UPPER(vehiculo.placa) AS placa,
UPPER(vehiculo.chip) AS chip,
ROUND(viaje.n_viaje,1) AS vuelta,
viaje.terminal as terminal,
DATE_FORMAT(viaje.h_salida,'%H:%i') AS hora,
IF(ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0)>=1,'Desconectado','Conectado') as estado,
ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0) as minutos 
FROM
	(select max(idviaje) as idviaje2 from  tblviaje  group by idviaje order by h_salida desc) temporal,
    tblviaje viaje,
    tblvehiculo vehiculo,
    tbl_ultimo_gps u
			WHERE	viaje.idviaje=temporal.idviaje2
        AND (viaje.idvehiculo = vehiculo.idvehiculo)
        AND DATE(viaje.f_viaje) = DATE(NOW())
        AND viaje.estado = 1
        AND viaje.eliminado = 1
        AND viaje.e_retorno=0
        AND vehiculo.idgps=u.deviceID
        AND vehiculo.idruta='02'
GROUP BY viaje.idvehiculo
ORDER BY estado DESC");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);
?>
