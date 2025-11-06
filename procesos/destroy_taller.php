<?php
$codigo= intval($_REQUEST['codigo']);
include 'cn.php';
$sql = "delete from tbl_taller where codigo=$codigo";
@mysql_query($sql);
echo json_encode(array('success'=>true));
?>