<?php
session_start();
include_once '../../php/dbconnect.php';
array_walk($_POST, 'limpiarCadena');
array_walk($_GET, 'limpiarCadena');
mysqli_query($con,"SET NAMES utf8") ;
$latitud=@$_POST["latitud"];
$longitud=@$_POST["longitud"];
$accion=@$_POST['accion'];
$idruta=@$_SESSION['idruta'];
$sentido=@$_POST['sentido'];
if($accion=="1"){
    $delete="delete from tblrecorrido where idruta=$idruta";    
}
elseif($accion=="2"){
    $delete="delete from tblrecorrido where latitud=$latitud and longitud=$longitud  
    and idruta=$idruta and sentido=$sentido";
}

$resultado=mysqli_query($con,$delete) or die("error=>".mysqli_error($con));
mysqli_close($con);






