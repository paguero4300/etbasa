<?php
session_start();
include_once '../../php/dbconnect.php';

if (!isset($_SESSION['nomusuario'])) {
    exit(json_encode(['success' => false, 'message' => 'Usuario no identificado.']));
}

if (!isset($_GET['id'])) {
    exit(json_encode(['success' => false, 'message' => 'ID de documento no proporcionado.']));
}

$id = mysqli_real_escape_string($con, $_GET['id']);

$query = "SELECT * FROM tbl_vehiculo_documentos WHERE id = '$id'";
$result = mysqli_query($con, $query);

if ($documento = mysqli_fetch_assoc($result)) {
    echo json_encode($documento);
} else {
    echo json_encode(['success' => false, 'message' => 'Documento no encontrado.']);
}

mysqli_close($con);
?>