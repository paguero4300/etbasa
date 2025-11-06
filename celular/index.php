<?php
include 'db.php';
//date_default_timezone_set('America/Lima');
$records_per_page = 100;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $records_per_page;

$sql_count = "SELECT COUNT(*) FROM screensmart_latest";
$total_records = mysqli_query($conn, $sql_count)->fetch_row()[0];
$total_pages = ceil($total_records / $records_per_page);

$sql = "SELECT imei, battery_level, placa, padron, fechayhora FROM screensmart_latest order by padron LIMIT $offset, $records_per_page";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Editar Registros</title>
</head>

<body class="bg-gray-200">
    <?php include 'navbar.php'; ?>

    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4 flex items-center"><span class="material-icons mr-2">list</span>Listado de Dispositivos</h1>
        <table class="w-full text-md bg-white shadow-md rounded mb-4">
            <thead class="bg-blue-500 text-white">
                <tr class="border-b">
                    <th class="text-left p-3 px-5"><span class="material-icons mr-1">label</span>IMEI</th>
                    <th class="text-left p-3 px-5"><span class="material-icons mr-1">battery_std</span>Porcentaje Bateria</th>
                    <th class="text-left p-3 px-5"><span class="material-icons mr-1">directions_car</span>Placa</th>
                    <th class="text-left p-3 px-5"><span class="material-icons mr-1">badge</span>Padron</th>
                    <th class="text-left p-3 px-5"><span class="material-icons mr-1">access_time</span>Fecha/Hora</th>
                    <th class="text-left p-3 px-5">Acciones</th>
                </tr>
            </thead>
            <tbody>
    <?php 
    date_default_timezone_set('America/Lima');
    $current_datetime = new DateTime(); 
    $threshold = 5; // 5 minutos

    while($row = mysqli_fetch_assoc($result)): 
        $device_datetime = new DateTime($row['fechayhora']);
        $interval = $current_datetime->diff($device_datetime);
        $minutes_difference = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
        $is_disconnected = $minutes_difference >= $threshold;
        $battery_percentage = $row['battery_level'];
    ?>
        <tr class="border-b hover:bg-blue-200 transition ease-in-out duration-150 <?php echo $is_disconnected ? 'bg-yellow-100' : ''; ?>" <?php echo $is_disconnected ? 'title="Desconectado"' : ''; ?>>
            <td class="p-3 px-5"><?php echo strtoupper($row['imei']); ?></td>
            <td class="p-3 px-5">
                <div class="relative pt-1">
                    <div class="flex mb-2 items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-gray-600 bg-gray-200">
                                <?php echo $battery_percentage; ?>%
                            </span>
                        </div>
                    </div>
                    <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-blue-200">
                        <div style="width:<?php echo $battery_percentage; ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center <?php echo ($battery_percentage < 20) ? 'bg-red-500' : (($battery_percentage < 50) ? 'bg-yellow-500' : 'bg-green-500'); ?>"></div>
                    </div>
                </div>
            </td>
            <td class="p-3 px-5"><?php echo $row['placa']; ?></td>
            <td class="p-3 px-5"><?php echo $row['padron']; ?></td>
            <td class="p-3 px-5">
                <?php echo $row['fechayhora']; ?>
                <?php if($is_disconnected): ?>
                    <span class="material-icons text-yellow-500" title="Desconectado">warning</span>
                <?php endif; ?>
            </td>
            <td class="p-3 px-5">
                <a href="edit.php?imei=<?php echo $row['imei']; ?>" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"><span class="material-icons mr-1">edit</span>Editar</a>
                <a href="eliminar.php?imei=<?php echo $row['imei']; ?>" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('¿Estás seguro de querer eliminar este registro?');"><span class="material-icons mr-1">delete</span>Eliminar</a>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>

        </table>

        <!-- Paginación -->
        <nav class="flex items-center justify-center mt-6">
            
        <?php 
        /*
        for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="edit_records.php?page=<?= $i ?>" class="px-3 py-2 border border-blue-500 text-blue-500 rounded hover:bg-blue-500 hover:text-white mx-1"><?= $i ?></a>
            <?php endfor; 
        */    
        ?>
        </nav>
    </div>
</body>

</html>

<?php mysqli_close($conn); ?>
