<?php

include 'db.php';

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recoger el ID de la geocerca enviada desde el formulario
$geozone_id = $_POST['geozone_id'];

// Preparar la consulta SQL para eliminar la geocerca
$sql = "DELETE FROM screensmart_geozones WHERE id=?";

// Preparar y ejecutar la consulta
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Error preparing statement: ' . $conn->error]);
    exit();
}

$stmt->bind_param('i', $geozone_id);

// Verificar si la eliminación fue exitosa y responder en consecuencia
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Geocerca eliminada con éxito.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al eliminar la geocerca.']);
}

// Cerrar la sentencia y la conexión a la base de datos
$stmt->close();
$conn->close();

?>
