<?php
header("Content-Type: text/html; charset=utf-8");
session_start();
$result = array();
include_once '../../php/dbconnect.php';
$idruta=$_SESSION['idruta'];
$row = @mysqli_fetch_row($rs);
mysqli_query($con,"SET NAMES utf8");
$sql="SELECT
viaje.idvehiculo as ve,
vehiculo.padron AS padron,
vehiculo.placa AS placa,
round(viaje.n_viaje,1) AS nvuelta,
viaje.terminal as nterminal,
DATE_FORMAT(viaje.h_salida,'%H:%i') AS hora,
CONCAT(persona1.a_paterno,
       ' ',
       persona1.a_materno,
       ' ',
       persona1.nombre) AS conductor,
CONCAT(persona2.a_paterno,
       ' ',
       persona2.a_materno,
       ' ',
       persona2.nombre) AS cobrador
FROM
(select max(idviaje) as idviaje2 from  tblviaje  group by idviaje order by h_salida desc) temporal,
       tblviaje viaje,
       tbloperador operador1,
       tbloperador operador2,
       tblpersona persona1,
       tblpersona persona2,
       tblvehiculo vehiculo
WHERE   viaje.idviaje=temporal.idviaje2
   AND (viaje.idvehiculo = vehiculo.idvehiculo)
   AND (viaje.idconductor = operador1.idoperador)
   AND (viaje.idcobrador = operador2.idoperador)
   AND (operador1.idpersona = persona1.idpersona)
   AND (operador2.idpersona = persona2.idpersona)
   AND DATE(viaje.f_viaje) = DATE(NOW())
   AND viaje.estado = 1
   AND viaje.eliminado = 1
   AND viaje.e_retorno=0
   AND vehiculo.idruta='$idruta'
        ORDER BY viaje.h_salida DESC";
$rs = mysqli_query($con,$sql);

$items = array();
while ($row = mysqli_fetch_object($rs)) {
       array_push($items, $row);
}

$result["rows"] = $items;
echo json_encode($result);
