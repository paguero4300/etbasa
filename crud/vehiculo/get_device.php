<?php
    session_start();
    include_once '../../php/dbconnect.php';
    $idruta=$_SESSION['idruta'];
    mysqli_query($con,"SET NAMES utf8") ;
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
	$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
	$offset = ($page-1)*$rows;
    $result = array();
    
    $consulta="select count(*)  from tblvehiculo where idruta='$idruta'";
    //echo $consulta;

    $rs = mysqli_query($con,$consulta) or die("problemas->".mysqli_error($con));
    $row = mysqli_fetch_row($rs);
    $result["total"] = $row[0];

    $consulta2="SELECT idvehiculo,padron,placa,idgps FROM tblvehiculo
    WHERE  idruta='$idruta'
    and eliminado=1
    AND estado=1  limit $offset,$rows;";

    $rs = mysqli_query($con,$consulta2) or die("problemas->".mysqli_error($con));
	
	$items = array();
	while($row = mysqli_fetch_object($rs)){
		array_push($items, $row);
	}
	$result["rows"] = $items;

    echo json_encode($result);
    mysqli_free_result($rs);
    mysqli_close($con);