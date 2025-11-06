<?php
/************************************
 * La variable no se ha creado,
 * el usuario no esta logeado
 * se redirecciona al login principal
 *************************************/
 if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("Location: login.php");
    exit;
}