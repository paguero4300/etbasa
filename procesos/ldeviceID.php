<?php
include 'cn.php';
$pad=$_GET["pad"];

mysql_query("SET NAMES utf8;");

$sql = "SELECT 
  FROM_UNIXTIME(dev.timestamp) AS f_gps,
  dev.latitude AS f_lat,
  dev.longitude AS f_lon,
  vehi.padron as f_nomgps,
  vehi.terminal as f_base,
  vehi.idruta as idruta,
  IFNULL(DATE(ult.fecha),'SIN DATOS') AS f_despacho,
  IFNULL(DATE_FORMAT(ult.hora, '%H:%i:%s'),'SIN DATOS') AS f_hora,
  IFNULL(ult.vuelta,'SIN DATOS') AS f_vuelta,
  IFNULL(vehi.chip,'SIN DATOS') AS f_ter,
  IFNULL(ult.terminal,'SIN DATOS') AS f_termi,
  IFNULL(ult.conductor,'SIN DATOS') AS f_con,
  IFNULL(ult.cobrador,'SIN DATOS') AS f_cob
FROM
  tblvehiculo vehi
 INNER JOIN tbl_ultimo_gps dev
 ON(vehi.idgps=dev.deviceID)
 AND vehi.padron='$pad'
AND idruta='08'
LEFT JOIN ultdespacho ult 
 ON (vehi.placa=ult.placa);";


$resulset = mysql_query($sql, $con) or die('no se pudo realizar el query'.mysql_error());

$arr = array();
while ($obj = mysql_fetch_object($resulset)) {

    $arr[] = array(
        'lat' => $obj->f_lat,
        'long' => $obj->f_lon,
        'nombre' => $obj->f_nomgps,
	'base' => $obj->f_base,
        'fecha' => $obj->f_gps,
	'vuelta' => $obj->f_vuelta,
        'terminal' => $obj->f_ter,
        'fdespacho' => $obj->f_despacho,
        'fhora' => $obj->f_hora,
        'chofer' => $obj->f_con,
        'cobrador' => $obj->f_cob,
	'fter'=>$obj->f_termi
        );
}


echo '' . json_encode($arr) . '';
