<?php
// actualizar_estado.php
include_once '../php/dbconnect.php';

// Obtener el ID del desvío desde la llamada AJAX
$idDesvio = $_POST['idAlerta'] ?? null;

if ($idDesvio !== null) {
    // Preparar la consulta para actualizar el estado en tbl_desvios_ruta
    $updateQuery = "UPDATE tbl_desvios_ruta SET estado = 0 WHERE id = ?";
    $stmt = $conexion->prepare($updateQuery);
    $stmt->bind_param("i", $idDesvio);
    $success = $stmt->execute();

    // Cerrar la conexión y liberar recursos
    $stmt->close();
    $conexion->close();

    // Devolver respuesta JSON
    header('Content-Type: application/json');
    echo json_encode(['success' => $success]);
} else {
    // Si no se recibió ID, devolver error
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No se proporcionó ID']);
}
