<?php
    
	session_start();
    include_once '../php/dbconnect.php';
    $idruta=$_SESSION['idruta'];
	$empresa=$_SESSION['nomusuario'];
	mysqli_query($con,"SET NAMES utf8") ;
	$result = array();
    $consulta="SELECT 
    v.idvehiculo,
    v.padron,
    v.placa,
    v.idgps,
    DATE_FORMAT(from_unixtime(l.timestamp),'%d-%m-%Y %H:%i') AS fecha,
    IF(ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(l.timestamp)))/60,0)<120,'c','d') as estado,
    l.speedKPH AS velocidad,
    l.latitude as lat,
    l.longitude as lon
    FROM tblvehiculo v
    INNER JOIN lastPosition l
    ON (v.idgps=l.deviceID)
    WHERE v.idruta in ('24','25') AND v.eliminado=1 AND v.estado=1
    ORDER BY v.padron";
    $rs = mysqli_query($con,$consulta) or die("problemas->".mysqli_error($con));
	$items = array();
	while($row = mysqli_fetch_object($rs)){
		array_push($items, $row);
	}

    echo json_encode($items);
    mysqli_close($con);