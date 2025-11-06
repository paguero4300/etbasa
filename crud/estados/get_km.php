<?php
session_start();

include_once '../../php/dbconnect.php';
$codruta=$_SESSION['idruta'];
$conexion   = new mysqli($database['hostname'], $database['username'], $database['password'], $database['database'], $database['port']);
if ($conexion->connect_error){
  die('Error de conexión: ' . $conexion->connect_error); 
}

  $accID    =$_SESSION['nomusuario'];

  $sql="select v.placa,v.padron,dev.simPhoneNumber as chip,
  FROM_UNIXTIME(u.timestamp) as fec_hora,
  IF(ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0)>60,
  'Desconectado','Conectado') as estado,
  ROUND(TIME_TO_SEC(TIMEDIFF(now(),FROM_UNIXTIME(u.timestamp)))/60,0) as time_min ,
  u.speedKPH as velocidad,
  v.uf_trabajo AS fecha_trabajo
  from tblvehiculo v ,tbl_ultimo_gps u,Device dev
  where v.idgps=u.deviceID
  and v.idgps=dev.deviceID
  and u.accountID='$accID'
  order by time_min DESC";


  $result = $conexion->query($sql);
  
  if ($result->num_rows > 0){
    while($fila= $result->fetch_array(MYSQLI_ASSOC)){
    
      $track[] = array(
        'placa' => utf8_encode($fila['placa']),
        'padron'=> utf8_encode($fila['padron']),
        'chip'=> utf8_encode($fila['chip']),
        'fec_hora'=> utf8_encode($fila['fec_hora']),
        'estado'=> utf8_encode($fila['estado']),
        'time_min'=> utf8_encode($fila['time_min']),
        'velocidad'=> utf8_encode($fila['velocidad']),
        'fecha_trabajo'=>utf8_encode($fila['fecha_trabajo'])
     );
    
    }
  }

  echo json_encode($track);


  //$conexion->close(); //cerramos la conexión

  


