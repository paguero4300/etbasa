<?php
session_start();
include_once '../../php/dbconnect.php';
$id = intval($_REQUEST['idvehiculo']);
$padron =@$con->real_escape_string($_REQUEST['padron']);
$placa = @$con->real_escape_string($_REQUEST['placa']);
$idgps = @$con->real_escape_string($_REQUEST['idgps']);

$sql = "update tblvehiculo set padron='$padron',placa='$placa',idgps='$idgps' where idvehiculo=$id";

$result = mysqli_query($con,$sql) or die("problemas->".mysqli_error($con)); ;
if ($result){
	echo json_encode(array(
		'id' => $id,
		'padron' => $padron,
		'placa' => $placa,
		'idgps' => $idgps
	));
} else {
	echo json_encode(array('errorMsg'=>'Some errors occured.'));
}

//mysqli_free_result($result);
mysqli_close($con);