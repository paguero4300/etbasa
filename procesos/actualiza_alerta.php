<?php
include 'cn.php';
$alerta=$_GET["alerta"];
$sql='update tblalertas set estado=1 where idAlerta='.$alerta;
$rs = mysql_query($sql);
?>
