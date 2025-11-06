<?php


$host = '45.77.202.56'; // Cambiar seg�n tu configuraci�n
$user = 'root';
$password = 'df02489cdda24fcda99e28baab8a4196';
$database = 'gts';

// Establecer conexión a la base de datos
$conn = new mysqli($host, $user, $password, $database);

// Configurar la conexión para que use UTF-8
$conn->set_charset("utf8");

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener los grifos
$sql = "SELECT nombre, latitud, longitud FROM grifos";

// Ejecutar la consulta
$result = $conn->query($sql);

// Inicializar array para almacenar los datos
$grifos = [];

if ($result) {
    if ($result->num_rows > 0) {
        // Recorrer los resultados y almacenarlos en el array
        while ($row = $result->fetch_assoc()) {
            // Asegurarse de que los valores estén codificados en UTF-8
            $grifos[] = array_map("utf8_encode", $row);
        }
    } else {
        // Si no hay resultados
        $grifos = ["error" => "No se encontraron datos"];
    }
} else {
    // Si la consulta falla
    $grifos = ["error" => "Error en la consulta: " . $conn->error];
}

// Devolver los datos como JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($grifos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// Cerrar la conexión
$conn->close();
