<?php

include 'db.php';
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT id, name, ST_AsText(polygon) as polygon FROM screensmart_geozones";
$result = mysqli_query($conn, $query);

$geozones = array();
while($row = mysqli_fetch_assoc($result)) {
    $geozones[] = $row;
}

echo json_encode($geozones);

mysqli_close($conn);

?>
