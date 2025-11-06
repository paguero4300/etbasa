<?php
session_start();
include_once '../../php/dbconnect.php';
mysqli_query($con,"SET NAMES utf8");

$select="select * from tblrecorrido where idruta in ('24','25') ORDER BY id";
$resultado=mysqli_query($con,$select) or die("error=>".mysqli_error($con));
$filas = $resultado -> num_rows;
if($filas>0)
{
while($row = $resultado->fetch_array(MYSQLI_ASSOC)){
    $track[] = array(
      'latitud'=> $row['latitud'],
      'longitud'=> $row['longitud'],
      'idruta'=> $row['idruta'],
      'sentido'=> $row['sentido']
    );
  }
}

echo json_encode($track);
mysqli_close($con);

