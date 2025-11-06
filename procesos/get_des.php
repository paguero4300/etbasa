<?php

$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 63;
$offset = ($page-1)*$rows;
$result = array();
include 'cn.php';
$row = mysql_fetch_row($rs);
mysql_query("SET NAMES utf8");
$result["total"] = $row[0];
$rs = mysql_query("SELECT padron,nvuelta,TIME(hora) AS hora , nterminal,conductor,cobrador FROM tbldspunico
WHERE DATE(fecha)=DATE(NOW())
AND padron between '001' and '064'
AND `etrabajo`='1'
ORDER by hora ASC;");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);
