<?php
session_start();
include_once '../../php/dbconnect.php';

if (!isset($_SESSION['nomusuario'])) {
    exit('Usuario no identificado. Por favor, inicie sesión.');
}

if (!isset($_GET['idvehiculo'])) {
    exit('ID de vehículo no proporcionado.');
}

$idvehiculo = mysqli_real_escape_string($con, $_GET['idvehiculo']);

$query = "SELECT * FROM tbl_vehiculo_documentos WHERE idvehiculo = '$idvehiculo' ORDER BY fecha_vencimiento";
$result = mysqli_query($con, $query);

$documentos = array();
while ($row = mysqli_fetch_assoc($result)) {
    $documentos[] = $row;
}

echo json_encode($documentos);
mysqli_close($con);
?>