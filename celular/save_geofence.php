<?php
include 'db.php';

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recoger los datos del formulario
$name = $_POST['name'];
$coordinates = $_POST['coordinates'];

// Validar que las coordenadas no estén vacías
if (empty($coordinates)) {
    die("Error: Las coordenadas están vacías.");
}


$points = explode(", ", $coordinates);

// Verificar si el polígono está cerrado
if ($points[0] !== end($points)) {
    // Cerrar el polígono añadiendo el primer punto al final
    $coordinates .= ", " . $points[0];
}



if (!preg_match('/^(-?\d+(\.\d+)?)\s(-?\d+(\.\d+)?)(,\s(-?\d+(\.\d+)?)\s(-?\d+(\.\d+)?))*$/', $coordinates)) {
    echo "Coordenadas recibidas: $coordinates<br>";
    die("Error: Formato de coordenadas inválido.");
}


// Validar que el polígono tenga al menos 4 puntos (incluyendo el punto de cierre)
$coordsArray = explode(", ", $coordinates);
if (count($coordsArray) < 4) {
    die("Error: Un polígono válido debe tener al menos 4 puntos.");
}

// Validar que el polígono sea cerrado (el primer punto y el último punto deben ser iguales)
if ($coordsArray[0] !== end($coordsArray)) {
    die("Error: El polígono debe ser cerrado. El primer punto y el último punto deben ser iguales.");
}

// Convertir las coordenadas a formato WKT (Well-Known Text)
$polygon = "POLYGON(($coordinates))";

// Preparar la consulta
$stmt = $conn->prepare("INSERT INTO screensmart_geozones (name, polygon) VALUES (?, ST_GeometryFromText(?))");

// Enlazar parámetros
$stmt->bind_param("ss", $name, $polygon);

// Ejecutar la consulta y verificar el resultado
if ($stmt->execute()) {
    echo "<script type='text/javascript'>
    alert('Geozona guardada con éxito.');
    window.location.href = 'geozona.php';
    </script>";
} else {
    echo "Error al guardar la geozona: " . $stmt->error;
}

// Cerrar la consulta preparada
$stmt->close();

// Cerrar la conexión a la base de datos
$conn->close();


?>
