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

if (!$id) {
    exit(json_encode(['success' => false, 'message' => 'ID de documento no proporcionado.']));
}

$query = "DELETE FROM tbl_vehiculo_documentos WHERE id = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Documento eliminado con éxito.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar documento: ' . mysqli_error($con)]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>