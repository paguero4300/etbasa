<?php
session_start();
include_once '../../php/dbconnect.php';
$codruta=$_SESSION['idruta'];
isset($_GET['time']) ? $time = cambiaf_a_mysql($_GET['time']) : $time = '';
isset($_GET['time2']) ? $time2 = cambiaf_a_mysql($_GET['time2']) : $time2 = '';


//asignamos fechas predefinidas
$time=$time." 00:00:00";
$time2=$time2." 23:59:00";

$start=$time;
$tostart = DateTime::createFromFormat('Y-m-d H:i:s',$start,new DateTimeZone('America/Lima'));
$d1=$tostart->getTimestamp();

$end=$time2;
$toend = DateTime::createFromFormat('Y-m-d H:i:s',$end,new DateTimeZone('America/Lima'));
$d2=$toend->getTimestamp();

$conexion   = new mysqli($database['hostname'], $database['username'], $database['password'], $database['database'], $database['port']);
if ($conexion->connect_error){
  die('Error de conexión: ' . $conexion->connect_error); 
}

  $accID    =$_SESSION['nomusuario'];
  $cars     = array();
  $placa    =array();
  $padron   =array();
  $sql2="SELECT  d.deviceID,v.placa,v.padron  
  FROM Device d,tblvehiculo  v
  WHERE ( (d.deviceID=v.idgps)
  AND (d.accountID='$accID')
  AND (v.idruta='$codruta') )";  

  $result2 = $conexion->query($sql2);
  if ($result2->num_rows > 0){
    while($row = $result2->fetch_array(MYSQLI_ASSOC)){
        $cars[]=$row['deviceID'];
        $placa[]=$row['placa'];   
        $padron[]=$row['padron'];          
    }
    



    // Identificamos el total de equipos en CARS
    $totalCars = count($cars);
    $track    = array();

    // Realizamos una consulta detallada por cada dispositivo
    for($i = 0;$i<$totalCars;$i++) {

          $consulta="SELECT deviceID,round(sum(odometerKM),0)  recorrido,
          '$placa[$i]' as placa,'$padron[$i]' as padron
          FROM
          ((SELECT deviceID,-odometerKM AS odometerKM FROM EventData
          WHERE ((accountID='$accID') 
          AND (deviceID='".$cars[$i]."') 
          AND (timestamp>='$d1')  AND (timestamp<='$d2')) 
          ORDER BY timestamp LIMIT 1) 
          UNION ALL
          (SELECT deviceID,odometerKM  FROM EventData 
          WHERE ((accountID='$accID') AND (deviceID='".$cars[$i]."') 
          AND (timestamp>='$d1') AND (timestamp<='$d2')) 
          ORDER BY timestamp DESC LIMIT 1)) t
          WHERE deviceID='".$cars[$i]."'
          GROUP BY deviceID
          LIMIT 1;";
          $resultado = $conexion->query($consulta);     
          if ($resultado -> num_rows > 0){
            while($fila = $resultado->fetch_array(MYSQLI_ASSOC)){
              $track[] = array(
              'deviceID' => utf8_encode($fila['deviceID']),
              'placa'=> utf8_encode($fila['placa']),
              'padron'=> utf8_encode($fila['padron']),
              'recorrido'=> abs(utf8_encode($fila['recorrido']))
           );
       } 
      } 
    } 
      echo json_encode($track);
  }else{
    $track[] = array(
        'deviceID'   => "-",
        'placa'   => "-",
        'padron'   => "-",
        'recorrido'   => "-"
      );
    echo json_encode($track);
  }
  $conexion->close(); //cerramos la conexión

  function cambiaf_a_mysql($fecha){
      return date("Y-m-d", strtotime($fecha));
  }




