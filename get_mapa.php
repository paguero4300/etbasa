<?php
error_reporting(0);
session_start();

$account = "soldeoro";
$pass = "soldeoro";

isset($_GET['unitID']) ? $unitID = $_GET['unitID'] : $unitID = '';
isset($_GET['limit']) ? $limit = $_GET['limit'] : $limit = '3800';
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';

$url = "http://soldeoro.smartindustrype.com/events/data.json?a=" . $account . "&p=" . $pass . "&d=" . $unitID . "&l=" . $limit . "&at=true&rf=" . $time . "&rt=" . $time2;


$data = file_get_contents($url);

$products = json_decode($data, true);


$items = array();
foreach ($products as $datos2) {
	foreach ($datos2 as $datos3) {
		foreach ($datos3 as $datos4) {
			foreach ($datos4 as $dato) {
				array_push($items, $dato);
			}
		}
	}
}


header("Content-Type: text/html;charset=UTF-8");
echo json_encode($items);


function cambiaf_a_mysql($fecha)
{
	return date("Y/m/d/H:i:s", strtotime($fecha));
}
