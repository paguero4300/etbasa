<?php
session_start();
include_once '../../php/dbconnect.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data === null) {
    die(json_encode(['error' => 'Datos JSON inválidos']));
}

// Iniciar transacción
mysqli_begin_transaction($con);

try {
    foreach ($data as $key => $points) {
        list($idruta, $sentido) = explode('_', $key);
        
        // Eliminar los puntos existentes para esta ruta y sentido
        $delete = "DELETE FROM tblrecorrido WHERE idruta = ? AND sentido = ?";
        $stmt = mysqli_prepare($con, $delete);
        mysqli_stmt_bind_param($stmt, "ss", $idruta, $sentido);
        mysqli_stmt_execute($stmt);
        
        // Insertar los nuevos puntos
        $insert = "INSERT INTO tblrecorrido (idruta, sentido, latitud, longitud) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($con, $insert);
        
        foreach ($points as $point) {
            mysqli_stmt_bind_param($stmt, "ssdd", $idruta, $sentido, $point['lat'], $point['lng']);
            mysqli_stmt_execute($stmt);
        }
    }
    
    // Commit la transacción
    mysqli_commit($con);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    // Rollback en caso de error
    mysqli_rollback($con);
    echo json_encode(['error' => $e->getMessage()]);
}

mysqli_close($con);
?>