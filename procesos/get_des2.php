<?php
header("Content-Type: text/html; charset=utf-8");
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 80;
$offset = ($page-1)*$rows;
$result = array();
include 'cn.php';
$row = @mysql_fetch_row($rs);

mysql_query("SET NAMES utf8");

$result["total"] = $row[0];

$rs = mysql_query("SELECT
     distinct(viaje.idvehiculo) as ve,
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
        AND vehiculo.idruta='08'
GROUP BY viaje.idvehiculo
ORDER BY viaje.h_salida DESC");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}

$result["rows"] = $items;


//$consulta = mysql_query("");

/*
while ($row = mysql_fetch_array($consulta))	{
	$entry = array(	'conductor'	=> 'TOTAL UNIDADES DESPACHADAS', 'cobrador'=> $row['total'], );
	$jsonData[] = $entry;
	}

*/



$result["footer"] =0;


echo json_encode($result);

?>
