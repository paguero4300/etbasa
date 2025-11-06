<?php
include 'cn.php';
$f_viaje=cambiaf_a_mysql($_GET["fecha"]);
$sentido='B';
$rs = mysql_query("select salida,pad,
	   sum(mcv) as mcv,
		sum(palm) as palm,
		sum(mgp) as mgp,
		sum(hbc) as hbc,
		sum(pnv) as pnv,
		sum(trjp) as trjp,
		sum(ptb) as ptb,
		sum(pal) as pal,
		sum(ovp) as ovp,
		sum(tpal) as tpal
    from (select @p_fviaje:='$f_viaje' i ) as parametro_viaje ,(select @p_sentido:='$sentido' p ) as parametro_sentido,
	  vista_planilla_sentida_vuelta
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