<?php
include 'db.php';

$imei = $_GET['imei'];
$sql = "SELECT * FROM screensmart_latest WHERE imei=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $imei);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $placa = $_POST['placa'];
    $padron = $_POST['padron'];


    $sqlUpdate = "UPDATE screensmart_latest SET placa=?, padron=? /* ... otros campos ... */ WHERE imei=?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("sss", $placa, $padron, $imei);


    if ($stmtUpdate->execute()) {
        //echo "Registro actualizado exitosamente";
        header("Location:index.php");
    } else {
        echo "Error: " . $stmtUpdate->error;
    }

    $stmtUpdate->close();
}

$stmt->close();
?>

<!DOCTYPE html>
<?php include 'navbar.php'; ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
    <title>Editar Registro</title>
</head>
<body class="bg-gray-200">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">Editar Registro</h1>
        <form action="" method="post" class="max-w-lg mx-auto p-4 shadow-md mt-20 bg-white">
            <input type="text" name="placa" class="block border border-grey-light w-full p-3 rounded mb-4" value="<?php echo $row['placa']; ?>" placeholder="Placa" />
            <input type="text" name="padron" class="block border border-grey-light w-full p-3 rounded mb-4" value="<?php echo $row['padron']; ?>" placeholder="padron" />
            <!-- ... otros campos ... -->
            <button type="submit" class="w-full text-center py-3 rounded bg-blue-500 text-white hover:bg-blue-dark focus:outline-none my-1">Actualizar Registro</button>
        </form>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>
