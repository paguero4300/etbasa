<?php

//$offset = ($page - 1) * $rows;
$result = array();
include 'cn.php';
$row = @mysql_fetch_row($rs);
mysql_query("SET NAMES utf8");
$result["total"] = $row[0];
$rs = mysql_query("SELECT vehi.padron,
DATE((FROM_UNIXTIME(base.tiempo))) as fec,
TIME(FROM_UNIXTIME(base.tiempo)) as hora_ingreso,
TIMEDIFF(TIME(now()),TIME(FROM_UNIXTIME(base.tiempo))) as tiempo_base,
TIMESTAMPDIFF(MINUTE,FROM_UNIXTIME(base.tiempo),
FROM_UNIXTIME(UNIX_TIMESTAMP()))
as tiempo_minutos,
base.estado as estado,
base.base as base_ubi,
vehi.idgps as gps,
DATE(ult.fecha) as fec_despacho,
TIME(ult.hora) as hora_despacho,
ult.terminal as terminal_despacho
from tblvehiculo as vehi,tbl_ingresos_bases as base,ultdespacho as ult
where vehi.idgps=base.idgps
and vehi.padron=ult.padron
and DATE(FROM_UNIXTIME(base.tiempo))=DATE(now())
and base.estado=0
and base.base=10
order by tiempo_minutos DESC
");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);
