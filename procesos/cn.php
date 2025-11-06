<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


include_once('mysql_mysqli.inc.php');

$con = mysql_connect('localhost','root','df02489cdda24fcda99e28baab8a4196') or die ('no se pudo conectar'.mysql_error());

mysql_select_db('gts') or die ('No base de datos');
