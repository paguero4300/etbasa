<?php

$pad=$_GET["padron"];
$fec=cambiaf_a_mysql($_GET["fecha"]);
$result = array();
include 'cn.php';
$row = @mysql_fetch_row($rs);
mysql_query("SET NAMES utf8");
$result["total"] = $row[0];
$rs = mysql_query("select viaj.idviaje,viaj.terminal,
DATE_FORMAT(viaj.f_viaje,'%d-%m-%Y') as f_viaje,
DATE_FORMAT(viaj.h_salida,'%H:%i') as h_salida,
DATE_FORMAT(viaj.h_llegada,'%H:%i') as h_llegada
from tblviaje viaj,tblvehiculo vehi where viaj.idvehiculo=vehi.idvehiculo
and vehi.padron='$pad' and viaj.f_viaje='$fec'
and viaj.idruta='08'
and  viaj.estado=1 and  viaj.eliminado=1; ");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);


function cambiaf_a_mysql($fecha){
    return date("Y-m-d",strtotime($fecha));
}
