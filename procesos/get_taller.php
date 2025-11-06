<?php
include 'cn.php';
$row = @mysql_fetch_row($rs);
mysql_query("SET NAMES utf8");
$result["total"] = $row[0];
$rs = mysql_query("select * from tbl_taller order by codigo desc;");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);
