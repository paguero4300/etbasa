<?php
include 'cn.php';
$sql = "select latitud,longitud from tblrutamapa where sentido='vuelta';";

$resulset = mysql_query($sql, $con) or die(mysql_error());

$arr = array();
while ($obj = mysql_fetch_object($resulset)) {

    $arr[] = array(
        'latitud' => $obj->latitud,
        'longitud' => $obj->longitud,
        );
}

header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

echo '' . json_encode($arr) . '';

?>
