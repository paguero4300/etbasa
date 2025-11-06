<?php
session_start();
include_once '../../php/dbconnect.php';
$idruta=$_SESSION['idruta'];
$result = array();
$consulta="select distinct idvehiculo,padron from tblvehiculo
where idruta='$idruta' and estado=1 and eliminado=1 and t_servidor=12
order by padron desc";
$rs = mysqli_query($con,$consulta) or die("error=>".mysqli_error($con));
$items = array();
while ($row = mysqli_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items);
