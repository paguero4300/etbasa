<?php
session_start();
include_once '../php/dbconnect.php';
mysqli_query($con,"SET NAMES utf8");

if (isset($_SESSION['nomusuario'])) {
    $cuenta = $_SESSION['nomusuario'];
} else {
    exit('Usuario no identificado. Por favor, inicie sesión.');
}


$consulta = "SELECT FROM_UNIXTIME(dev.timestamp) AS fechagps, 
dev.latitude AS latitud, 
dev.longitude AS longitud,
vehi.padron as padron,
vehi.placa as placa, 
dev.speedKPH as velocidad,
dev.heading as heading,
vehi.idruta as codigoruta,
IFNULL(vehi.ac_sentido,'SIN DATOS') AS rutaUnidad,
IFNULL(DATE(vehi.ac_fechahora),'SIN DATOS') AS fechaDespacho, IFNULL(DATE_FORMAT(vehi.ac_hora, '%H:%i:%s'),'SIN DATOS') AS horaDespacho,
IFNULL(vehi.ac_nvuelta,'SIN DATOS') AS numeroVuelta,IFNULL(vehi.ac_sentido,'SIN DATOS') AS terminalDespacho,
IFNULL(vehi.ac_conductor,'SIN DATOS') AS conductor,IFNULL(vehi.ac_cobrador,'SIN DATOS') AS cobrador
FROM
tblvehiculo vehi,lastPosition dev
WHERE vehi.idgps=dev.deviceID
AND dev.accountID='$cuenta'
AND vehi.estado=1
AND vehi.eliminado=1";


$resultados = mysqli_query($con, $consulta)  or die("problemas->".mysqli_error($con));
$arreglo = array();
$filas = $resultados -> num_rows;
if($filas>0)
{ 
	while ($obj = mysqli_fetch_object($resultados)) {
		$arreglo[] = array(
			'latitud' => $obj->latitud,
			'longitud' => $obj->longitud,
			'padron' => $obj->padron,
			'placa' => $obj->placa,
			'fecha' => $obj->fechagps,
			'numeroVuelta' => $obj->numeroVuelta,
			'terminalDespacho' => $obj->terminalDespacho,
			'fechaDespacho' => $obj->fechaDespacho,
			'horaDespacho' => $obj->horaDespacho,
			'conductor' => $obj->conductor,
			'cobrador' => $obj->cobrador,
			'velocidad' => $obj->velocidad,
			'heading' => $obj->heading,
			'rutaUnidad' => $obj->rutaUnidad,
			'codigoruta' => $obj->codigoruta
		);
	}
}

echo json_encode($arreglo);
mysqli_free_result($resultados);
mysqli_close($con);

