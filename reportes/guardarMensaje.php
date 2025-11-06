<?php 
include_once '../php/dbconnect.php';

// Obtener los datos del formulario
$idvehiculo = $_POST['idvehiculo'];
$mensaje = $_POST['mensaje'];

// Preparar la consulta SQL
$sql = "INSERT INTO mensajesDatero (idvehiculo, mensaje, fechahora, dt_e_mensajeria) VALUES (?, ?, NOW(), 1)";

// Comprobar y preparar la sentencia
$stmt = $conexion->prepare($sql);
if ($stmt === false) {
    die("Error en la preparación de la consulta: " . $conexion->error);
}

// Vincular parámetros y ejecutar la sentencia
$stmt->bind_param("ss", $idvehiculo, $mensaje);
if (!$stmt->execute()) {
    die("Error al ejecutar la consulta: " . $stmt->error);
}

// Comprobar si la inserción fue exitosa
if ($stmt->affected_rows > 0) {
    echo "Mensaje guardado con éxito.";
} else {
    echo "Error al guardar el mensaje: " . $conexion->error;
}

$stmt->close();
$conexion->close();
?>