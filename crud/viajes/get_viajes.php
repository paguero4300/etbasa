<?php
session_start();
include_once '../../php/dbconnect.php';
$pad=htmlspecialchars($_GET["padron"]);
$fec=cambiaf_a_mysql($_GET["fecha"]);
$idruta=$_SESSION['idruta'];
mysqli_query($con,"SET NAMES utf8");
$select="select viaj.idviaje,viaj.terminal,
DATE_FORMAT(viaj.f_viaje,'%d-%m-%Y') as f_viaje,
DATE_FORMAT(viaj.h_salida,'%H:%i') as h_salida,
DATE_FORMAT(viaj.h_llegada,'%H:%i') as h_llegada
from tblviaje viaj,tblvehiculo vehi where viaj.idvehiculo=vehi.idvehiculo
and vehi.padron='$pad' and viaj.f_viaje='$fec'
and viaj.idruta='$idruta'
and  viaj.estado=1 and  viaj.eliminado=1;";
$consulta = mysqli_query($con,$select);

$items = array();
while ($row = mysqli_fetch_object($consulta)) {
    array_push($items, $row);
}

echo json_encode($items);
mysqli_close($con);

function cambiaf_a_mysql($fecha){
    return date("Y-m-d",strtotime($fecha));
}
