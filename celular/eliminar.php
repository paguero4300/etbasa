<?php
include 'db.php';

if(isset($_GET['imei'])) {
    $imei = $_GET['imei'];

    $sql = "DELETE FROM screensmart_latest WHERE imei = '$imei'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Redireccionar de vuelta a la página principal
    } else {
        echo "Error al eliminar el registro: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    header("Location: index.php");
}
?>
