<?php
include_once '../../php/dbconnect.php';
$idviaje = htmlspecialchars($_REQUEST['idviaje']);
$rs = mysqli_query($con,"SELECT
        UPPER(relo.nombre) AS nombre_reloj,viaje.h_programada,viaje.h_marcada,
        IF(viaje.h_marcada = '00:00:00','',
        EXTRACT(MINUTE FROM TIMEDIFF(viaje.h_marcada, viaje.h_programada))) AS minutos
    FROM
        tbldetalleviajrelo AS viaje,
        tblreloj AS relo
WHERE
    viaje.idreloj = relo.idreloj
        AND idviaje = '$idviaje'
ORDER BY relo.n_orden	
;");


$items = array();
while ($row = mysqli_fetch_object($rs)) {
    array_push($items, $row);
}
    echo json_encode($items,JSON_UNESCAPED_UNICODE);
    mysqli_close($con);
?>
