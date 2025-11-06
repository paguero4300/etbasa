<?php
header("Content-Type: text/html; charset=utf-8");

include_once '../../php/dbconnect.php';
mysqli_query($con,"SET NAMES utf8");

$rs = mysqli_query($con,"select op.idoperador, concat( pr.a_paterno,' ', pr.a_materno ,', ',pr.nombre ) as n_comp
from tbloperador op, tblpersona pr
where pr.idpersona=op.idpersona and op.t_servidor=12 and pr.eliminado=1 and pr.estado=1 and ( op.tipo=0 or op.tipo=2 ) 
order by n_comp asc") or die("error=>".mysqli_error($con));



$items = array();
while ($row = mysqli_fetch_object($rs)) {
    array_push($items, $row);
}

echo json_encode($items);

