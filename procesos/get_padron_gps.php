<?php
header("Content-Type: text/html; charset=utf-8");
$result = array();
include 'cn.php';
mysql_query("SET NAMES utf8");
$rs = mysql_query("select distinct padron,idgps from tblvehiculo
where padron BETWEEN '001' AND '300' 
and idruta='08'
 and estado=1 and eliminado=1
order by padron asc");
$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items);
