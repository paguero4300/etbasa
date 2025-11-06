<?php
header("Content-Type: text/html; charset=utf-8");
$q = isset($_POST['q']) ? strval($_POST['q']) : '';
include 'cn.php';
mysql_query("SET NAMES utf8;");

$query="SELECT vehi.padron AS f_padron,vehi.placa as 
	f_placa,vehi.terminal   as f_terminal
   	FROM   tbl_ultimo_gps d,tblvehiculo vehi
   	WHERE d.deviceID=vehi.idgps
   	and  accountid='milenium'
	and vehi.idruta='08'
   	ORDER BY vehi.padron ASC"; 

$rs = mysql_query($query) or die(mysql_error());

$rows = array();
while ($row = mysql_fetch_assoc($rs)) {
    $rows[] = $row;
}
echo json_encode($rows);

     
