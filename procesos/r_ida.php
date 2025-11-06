<?php
header("Content-Type: text/html; charset=utf-8");
include "cn.php";
mysql_query("SET NAMES utf8;");
$sql = "SELECT FROM_UNIXTIME(dev.timestamp) AS fechagps, dev.latitude AS latitud, dev.longitude AS longitud,
				  vehi.padron as padron,vehi.placa as placa, dev.speedKPH as velocidad,IFNULL(vehi.idruta,'SIN DATOS') AS rutaUnidad,
				  IFNULL(DATE(ult.fecha),'SIN DATOS') AS fechaDespacho, IFNULL(DATE_FORMAT(ult.hora, '%H:%i:%s'),'SIN DATOS') AS horaDespacho,
				  IFNULL(ult.vuelta,'SIN DATOS') AS numeroVuelta,IFNULL(ult.terminal,'SIN DATOS') AS terminalDespacho,
				  IFNULL(ult.conductor,'SIN DATOS') AS conductor,IFNULL(ult.cobrador,'SIN DATOS') AS cobrador
				 FROM
				  tblvehiculo vehi
				 INNER JOIN tbl_ultimo_gps dev
				 ON(vehi.idgps=dev.deviceID)
				AND dev.accountID='tpesquero'
				AND vehi.estado=1
				AND vehi.eliminado=1
				LEFT JOIN ultdespacho ult
				ON (vehi.placa=ult.placa)
				WHERE ult.terminal='A';";

				                                      

$resulset = mysql_query($sql, $con) or die('no se pudo realizar el query');

$arr = array();
while ($obj = mysql_fetch_object($resulset)) {

    $arr[] = array(
        'latitud' => $obj->latitud,
        'longitud' => $obj->longitud,
        'padron' => $obj->padron,
        'placa' => $obj->placa,
        'fecha' => $obj->fechagps,
		'numeroVuelta' => $obj->numeroVuelta,
        'terminalDespacho' => $obj->terminalDespacho,
        'fechaDespacho' => $obj->fechaDespacho,
        'horaDespacho' => $obj->horaDespacho,
        'conductor' => $obj->conductor,
        'cobrador' => $obj->cobrador,
		'velocidad'=>$obj->velocidad,
		'rutaUnidad'=>$obj->rutaUnidad,
        );
}

echo '' . json_encode($arr) . '';

mysql_close($con);
