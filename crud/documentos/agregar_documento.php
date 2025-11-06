<?php
session_start();
include_once '../../php/dbconnect.php';

if (!isset($_SESSION['nomusuario'])) {
    exit(json_encode(['success' => false, 'message' => 'Usuario no identificado.']));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['success' => false, 'message' => 'Método no permitido.']));
}

// Sanitizar y validar entradas
$idvehiculo = filter_input(INPUT_POST, 'idvehiculo', FILTER_SANITIZE_NUMBER_INT);
$tipo_documento = filter_input(INPUT_POST, 'tipo_documento', FILTER_SANITIZE_STRING);
$numero_documento = filter_input(INPUT_POST, 'numero_documento', FILTER_SANITIZE_STRING);
$fecha_emision = filter_input(INPUT_POST, 'fecha_emision', FILTER_SANITIZE_STRING);
$fecha_vencimiento = filter_input(INPUT_POST, 'fecha_vencimiento', FILTER_SANITIZE_STRING);
$observaciones = filter_input(INPUT_POST, 'observaciones', FILTER_SANITIZE_STRING);

// Validar que todos los campos requeridos estén presentes
if (!$idvehiculo || !$tipo_documento || !$numero_documento || !$fecha_emision || !$fecha_vencimiento) {
    exit(json_encode(['success' => false, 'message' => 'Todos los campos son requeridos.']));
}

// Calcular el estado basado en la fecha de vencimiento
$hoy = new DateTime();
$vencimiento = new DateTime($fecha_vencimiento);
$diferencia = $hoy->diff($vencimiento);

if ($vencimiento < $hoy) {
    $estado = 'vencido';
} elseif ($diferencia->days <= 30) {
    $estado = 'por_vencer';
} else {
    $estado = 'vigente';
}

// Preparar la consulta SQL
$query = "INSERT INTO tbl_vehiculo_documentos (idvehiculo, tipo_documento, numero_documento, fecha_emision, fecha_vencimiento, estado, observaciones) 
          VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "issssss", $idvehiculo, $tipo_documento, $numero_documento, $fecha_emision, $fecha_vencimiento, $estado, $observaciones);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Documento agregado con éxito.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al agregar documento: ' . mysqli_error($con)]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>