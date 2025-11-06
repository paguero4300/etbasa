<?php
session_start();

$conn = mysqli_connect("localhost", "root", "df02489cdda24fcda99e28baab8a4196") or die("Could not connect");
mysqli_select_db($conn, "gts") or die("could not connect database");

$idruta=$_SESSION['idruta'];
$filename =@$_FILES["file"]["tmp_name"];
$extension =@$_FILES["file"]["name"];

if (isset($filename)) {
    
    $ext     = pathinfo($extension, PATHINFO_EXTENSION);
    $allowed = array('csv');
    
    if (in_array($ext, $allowed)) {
        
        if ($_FILES["file"]["size"] > 0) {
            
            $file = fopen($filename, "r");
            while (($emapData = fgetcsv($file, 100000, ",")) !== FALSE) {
                
                //It wiil insert a row to our subject table from our csv file`
                $sql = "INSERT INTO tblrecorrido(latitud,longitud,idruta,sentido)
                    VALUES 
                    (   '$emapData[0]',
                        '$emapData[1]',
                        '$idruta',
                        '$emapData[2]'
                    );";
                
                
                $result = mysqli_query($conn, $sql);
                if (!$result) {
                    echo "1";
                    die();
                    
                }
                
            }
            fclose($file);
            mysqli_close($conn);
            echo "2";
        }
    } else {
        echo "4";
    }
    
} else {
    echo "3";
}