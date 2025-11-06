<?php

$host = "45.77.202.56";
$user = "root";
$pass = "df02489cdda24fcda99e28baab8a4196";
$db = "gts";

$connection = new mysqli($host, $user, $pass, $db);

if ($connection->connect_error) {
    die('Connection failed: ' . $connection->connect_error);
}

$query = "SELECT latitude, longitude,fechayhora,battery_level,padron,round(speed,2) as speed,bearing FROM screensmart_latest where padron is not null order by padron";
$result = $connection->query($query);

$data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

$connection->close();
?>
