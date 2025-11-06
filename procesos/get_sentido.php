<?php
include 'cn.php';
$sentido=$_GET["sentido"];
$result = array();
mysql_query("SET NAMES utf8");

//-11.92005 ,-77.08406 laderas

if ($sentido=="A")
{
$rs = mysql_query("SELECT round((((acos(sin((-11.92005*pi()/180)) * 
sin((dev.latitude*pi()/180))+cos((-11.92005*pi()/180)) * 
cos((dev.latitude*pi()/180)) * cos(((-77.08406-dev.longitude)*pi()/180))))*180/pi())*60*1.1515*1.609344),2) as distance,
FROM_UNIXTIME(dev.timestamp) AS f_gps,
				  dev.latitude AS f_lat,
				  dev.longitude AS f_lon,
				  vehi.padron as f_nomgps,
				  vehi.terminal as f_base,
				  vehi.placa as f_placa,
				  IFNULL(DATE(ult.fecha),'SIN DATOS') AS f_despacho,
				  IFNULL(DATE_FORMAT(ult.hora, '%H:%i:%s'),'SIN DATOS') AS f_hora,
				  IFNULL(ult.vuelta,'SIN DATOS') AS f_vuelta,
				  IFNULL(ult.terminal,'SIN DATOS') AS ter_despacho,
				  IFNULL(ult.conductor,'SIN DATOS') AS f_con,
				  IFNULL(ult.cobrador,'SIN DATOS') AS f_cob
				FROM
				  tblvehiculo vehi
				 INNER JOIN tbl_ultimo_gps dev
				 ON(vehi.idgps=dev.deviceID)
				 AND (dev.accountID='transporte2')
				LEFT JOIN ultdespacho ult
				ON (vehi.placa=ult.placa)
			WHERE ult.terminal='B'
			AND ult.fecha=DATE(NOW())
			ORDER BY distance ASC");
}

else 
{
$rs = mysql_query("SELECT round((((acos(sin((-12.11683*pi()/180)) * 
sin((dev.latitude*pi()/180))+cos((-12.11683*pi()/180)) * 
cos((dev.latitude*pi()/180)) * cos(((-77.04184-dev.longitude)*pi()/180))))*180/pi())*60*1.1515*1.609344),2) as distance,
FROM_UNIXTIME(dev.timestamp) AS f_gps,
				  dev.latitude AS f_lat,
				  dev.longitude AS f_lon,
				  vehi.padron as f_nomgps,
				  vehi.terminal as f_base,
				  vehi.placa as f_placa,
				  IFNULL(DATE(ult.fecha),'SIN DATOS') AS f_despacho,
				  IFNULL(DATE_FORMAT(ult.hora, '%H:%i:%s'),'SIN DATOS') AS f_hora,
				  IFNULL(ult.vuelta,'SIN DATOS') AS f_vuelta,
				  IFNULL(ult.terminal,'SIN DATOS') AS ter_despacho,
				  IFNULL(ult.conductor,'SIN DATOS') AS f_con,
				  IFNULL(ult.cobrador,'SIN DATOS') AS f_cob
				FROM
				  tblvehiculo vehi
				 INNER JOIN tbl_ultimo_gps dev
				 ON(vehi.idgps=dev.deviceID)
				 AND (dev.accountID='transporte2')
				LEFT JOIN ultdespacho ult
				ON (vehi.placa=ult.placa)
			WHERE ult.terminal='A'
			AND ult.fecha=DATE(NOW())
			ORDER BY distance ASC");


}

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);

?>
