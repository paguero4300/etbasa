<?php
session_start();
error_reporting(0);
$account =$_SESSION['nomusuario'];
$pass = $_SESSION['nomusuario'];



if($_SESSION['nomusuario']==="etbasa2")
{ 
	$account ="etbasa";
	$pass ="aG3hyT!hBeKO";
}
elseif($_SESSION['nomusuario']==="etbasa")
{
	$account ="etbasa";
	$pass ="aG3hyT!hBeKO";
}
else
{
	$account =$_SESSION['nomusuario'];
	$pass = $_SESSION['nomusuario'];
}


isset($_GET['unitID']) ? $unitID =htmlspecialchars($_GET['unitID']) : $unitID = '';
isset($_GET['limit']) ? $limit = htmlspecialchars($_GET['limit']) : $limit = '2800';
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';
$url = "http://45.77.202.56:8056/events/data.json?a=" . $account . "&p=" . $pass . "&d=" . $unitID . "&l=" . $limit . "&at=true&rf=" . $time . "&rt=" . $time2;

$data = file_get_contents($url);
$products = json_decode($data, true);
$result["total"] = 3000;
$items = array();
foreach($products as $datos2)
{
	foreach($datos2 as $datos3)
	{
		foreach($datos3 as $datos4)
		{
			foreach($datos4 as $dato)
			{
				array_push($items, $dato);
			}	
		}	
	}
}

$result["rows"] = $items;
header("Content-Type: text/html;charset=UTF-8");
echo json_encode($result);

function cambiaf_a_mysql($fecha){
    return date("Y/m/d/H:i:s",strtotime($fecha));
}

