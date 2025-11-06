<?php
include 'cn.php';
$f_viaje=cambiaf_a_mysql($_GET["fecha"]);
$sentido='A';
$rs = mysql_query("select
    salida,pad,
	   sum(pd8) as pd8,
		sum(ovp) as ovp,
		sum(cdl) as cdl,
		sum(pal) as pal,
		sum(ptb) as ptb,
		sum(trjp) as trjp,
		sum(pnv) as pnv,
		sum(hbc) as hbc,
		sum(mgp) as mpg,
		sum(vp) as vp
    from (select @p_fviaje:='$f_viaje' i ) as parametro_viaje ,(select @p_sentido:='$sentido' p ) as parametro_sentido,
	  vista_planilla_sentida_ida
    group by salida;");

$items = array();
while ($row = mysql_fetch_object($rs)) {
    array_push($items, $row);
}
	echo json_encode($items);


function cambiaf_a_mysql($fecha){
    return date("Y-m-d",strtotime($fecha));
}

?>