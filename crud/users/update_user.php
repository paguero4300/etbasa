<?php
session_start();
include_once '../../php/dbconnect.php';
$id = intval($_REQUEST['id']);
$email =@$con->real_escape_string($_REQUEST['email']);
$password = @$con->real_escape_string($_REQUEST['password']);


$sql = "update users set email='$email',password=md5('$password')  where id=$id";

$result = mysqli_query($con,$sql) or die("problemas->".mysqli_error($con)); ;
if ($result){
	echo json_encode(array(
		'id' => $id,
		'email' => $email,
		'password' => $password
	));
} else {
	echo json_encode(array('errorMsg'=>'Some errors occured.'));
}

//mysqli_free_result($result);
mysqli_close($con);