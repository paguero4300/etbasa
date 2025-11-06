<?php
include 'db.php';
$conn = mysqli_connect($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$imeis = explode(",", $_GET['imei']); 
$date = $_GET['date'];
$startTime = $_GET['startTime'];
$endTime = $_GET['endTime'];

$imeiString = "'" . implode("','", $imeis) . "'";

$sql = "SELECT s.latitude, s.longitude, s.fechayhora,s.imei as imei, round(s.bearing,2) as bearing, 
        s.battery_level, s.nombre_geozona, l.padron
        FROM screensmart s
        INNER JOIN screensmart_latest l ON s.imei = l.imei
        WHERE s.imei IN ($imeiString) AND 
              DATE(s.fechayhora) = '$date' AND 
              TIME(s.fechayhora) BETWEEN '$startTime' AND '$endTime'";

$result = $conn->query($sql);
$data = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $row['padron'] = (string) $row['padron'];
        $data[] = $row;
    }
}

echo json_encode($data);

$conn->close();
?>