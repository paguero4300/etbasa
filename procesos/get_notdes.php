<?php
header("Content-Type: text/html; charset=utf-8");
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 80;
$offset = ($page-1)*$rows;
$result = array();

include 'cn.php';
$row = @mysql_fetch_row($rs);
$result["total"] = $row[0];
$rs = mysql_query("select ve.padron as padron,ve.placa as placa
from tblvehiculo ve
where not exists(
select 1
from tblviaje viaje
where viaje.idvehiculo=ve.idvehiculo and DATE(viaje.f_viaje)=date(now())
  and viaje.estado = 1
   and viaje.eliminado = 1
   and  viaje.e_retorno=0
) and ve.idruta='03' and ve.eliminado=1 and  ve.estado=1 and padron<>'800';");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
$result["rows"] = $items;

echo json_encode($result);
