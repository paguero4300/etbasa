<?php

$servername = "45.77.202.56";
$username = "root";
$password = "df02489cdda24fcda99e28baab8a4196";
$dbname = "gts";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>