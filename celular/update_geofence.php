<?php

include 'db.php';

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]);
    exit();
}

$geozone_id = $_POST['geozone_id'];
$coordinates = $_POST['coordinates'];


$points = explode(", ", $coordinates);

// Verificar si el polígono está cerrado
if ($points[0] !== end($points)) {
    // Cerrar el polígono añadiendo el primer punto al final
    $coordinates .= ", " . $points[0];
}


$polygonString = "POLYGON(($coordinates))";


$due = "UPDATE screensmart_geozones SET polygon=ST_GeomFromText('$polygonString') WHERE id=$geozone_id";
error_log("SQL Query: $due");



$sql = "UPDATE screensmart_geozones SET polygon=ST_GeomFromText(?) WHERE id=?";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Error preparing statement: ' . $conn->error]);
    exit();
}

$stmt->bind_param('si', $polygonString, $geozone_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Geocerca actualizada con éxito.', 'sql' => $due]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al actualizar la geocerca.', 'sql' => $due]);
}

$stmt->close();
$conn->close();

?>
