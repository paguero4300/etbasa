<?php
session_start();
include_once '../../php/dbconnect.php';
$idruta=$_SESSION['idruta'];
$sentido = htmlspecialchars($_REQUEST['sentido']);
$padron = htmlspecialchars($_REQUEST['padronDes']);
$conductor = htmlspecialchars($_REQUEST['conductor']);
$cobrador = htmlspecialchars($_REQUEST['cobrador']);
$hora = htmlspecialchars($_REQUEST['hora']);
$fecha = @trim(strftime("%Y-%m-%d", time()));
$datetime = $fecha . " " . $hora;
$sql ="CALL DSP_GENERADESPAHO_MOVILWEB('$idruta','$sentido','$fecha','$datetime','$padron','$conductor','$cobrador',3);";


$result =mysqli_query($con,$sql) or die("Error description: " . mysqli_error($con));
if ($result) 
	{
		echo json_encode(array('errorMsg' => 'Se despacho correctamente'));
	} 
else 
	{
		echo json_encode(array('errorMsg' => 'Ocurrio un error .', '' => $sql));
	}


