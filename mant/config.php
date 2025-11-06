<?php
// Configuración de conexión a la base de datos
$vServer = "45.77.202.56";
$vDatabase = "gts";
$vUser = "root";
$vPassword = "df02489cdda24fcda99e28baab8a4196";

// Crear conexión
$conn = new mysqli($vServer, $vUser, $vPassword, $vDatabase);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer conjunto de caracteres
$conn->set_charset("latin1");
?>