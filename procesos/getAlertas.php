<?php
include 'cn.php';


mysql_query("SET NAMES utf8;");

$sql = "select count(*) as total from tblalertas 
where accountID='milenium'
and date(fechaInsercion)=date(now())
and estado=0";


$resulset = mysql_query($sql, $con) or die('no se pudo realizar el query'.mysql_error());

$arr = array();
while ($obj = mysql_fetch_object($resulset)) {

    $arr[] = array(
        'total' => $obj->total,
     
        );
}


echo '' . json_encode($arr) . '';
