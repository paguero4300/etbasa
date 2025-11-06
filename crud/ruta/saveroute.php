<?php
session_start();
include_once '../../php/dbconnect.php';
mysqli_query($con,"SET NAMES utf8") ;
$latitud=$_POST["latitud"];
$longitud=$_POST["longitud"];
$sentido=$_POST['sentido'];
$idruta=$_SESSION['idruta'];
$insertar="insert into tblrecorrido(latitud,longitud,idruta,sentido)
values($latitud,$longitud,$idruta,$sentido);";
$resultado=mysqli_query($con,$insertar) or die("error=>".mysqli_error($con));
mysqli_close($con);



