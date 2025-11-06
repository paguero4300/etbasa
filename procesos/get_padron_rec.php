<?php
header("Content-Type: text/html; charset=utf-8");
$result = array();
include 'cn.php';
mysql_query("SET NAMES utf8");
$rs = mysql_query("select distinct idgps,padron from tblvehiculo
where estado='1' and eliminado='1' and idgps<>''
and idruta='08'
order by padron asc");
$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items);
