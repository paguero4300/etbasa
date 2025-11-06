<?php
session_start();

$account ="milenium";
$pass = "milenium";

isset($_GET['unitID']) ? $unitID = $_GET['unitID'] : $unitID = '';
isset($_GET['limit']) ? $limit = $_GET['limit'] : $limit = '2800';
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';

//http://104.131.112.236:8080/events/data.xml?a=transporte2&p=transporte3&d=3700510394&rf=2016/06/01/06:48&rt=2016/06/01/06:54&l=1500

$url = "http://144.202.62.233:8080/events/data.json?a=".$account."&p=".$pass."&d=".$unitID."&l=".$limit."&at=true&rf=".$time."&rt=".$time2;




$data = file_get_contents($url);

$products = json_decode($data, true);


$result["total"] = 2000;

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
 //echo $url;


 function cambiaf_a_mysql($fecha){
    return date("Y/m/d/H:i:s",strtotime($fecha));
}

