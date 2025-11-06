<?php
header("Content-Type: text/html; charset=utf-8");
$result = array();
include 'cn.php';
mysql_query("SET NAMES utf8");
$rs = mysql_query("select distinct padron from tblvehiculo
 where padron BETWEEN '100' AND '300' order by padron asc;");
$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items);
