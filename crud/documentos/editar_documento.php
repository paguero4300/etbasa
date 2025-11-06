<?php
session_start();
include_once '../../php/dbconnect.php';

if (!isset($_SESSION['nomusuario'])) {
    exit(json_encode(['success' => false, 'message' => 'Usuario no identificado.']));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['success' => false, 'message' => 'Método no permitido.']));
}

$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
$idvehiculo = filter_input(INPUT_POST, 'idvehiculo', FILTER_SANITIZE_NUMBER_INT);
$tipo_documento = filter_input(INPUT_POST, 'tipo_documento', FILTER_SANITIZE_STRING);
$numero_documento = filter_input(INPUT_POST, 'numero_documento', FILTER_SANITIZE_STRING);
$fecha_emision = filter_input(INPUT_POST, 'fecha_emision', FILTER_SANITIZE_STRING);
$fecha_vencimiento = filter_input(INPUT_POST, 'fecha_vencimiento', FILTER_SANITIZE_STRING);
$observaciones = filter_input(INPUT_POST, 'observaciones', FILTER_SANITIZE_STRING);

if (!$id || !$idvehiculo || !$tipo_documento || !$numero_documento || !$fecha_emision || !$fecha_vencimiento) {
    exit(json_encode(['success' => false, 'message' => 'Todos los campos son requeridos.']));
}

$query = "UPDATE tbl_vehiculo_documentos SET 
          tipo_documento = ?, 
          numero_documento = ?, 
          fecha_emision = ?, 
          fecha_vencimiento = ?, 
          observaciones = ?
          WHERE id = ? AND idvehiculo = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "sssssii", $tipo_documento, $numero_documento, $fecha_emision, $fecha_vencimiento, $observaciones, $id, $idvehiculo);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Documento actualizado con éxito.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar documento: ' . mysqli_error($con)]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>