<?php
$result = array();
include 'cn.php';
$padron=$_GET["padron"];
mysql_query("SET NAMES utf8");
$rs = mysql_query("select conductor from ultdespacho where padron='$padron';");
$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items,JSON_UNESCAPED_UNICODE);
