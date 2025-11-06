    <?php
    //ACCESO A LA BASE DE DATOS
    $DATABASE_HOST = '45.77.202.56';
    $DATABASE_USER = 'root'; 
    $DATABASE_PASS = 'df02489cdda24fcda99e28baab8a4196';
    $DATABASE_NAME = 'gts';
    //
    $con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
    if ( mysqli_connect_errno() ) {
        exit('Error de conexion Mysql: ' . mysqli_connect_error());
    }

    // Crear conexión
    $conexion = new mysqli($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS,$DATABASE_NAME);
    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }
    

    $database   = array(
    'hostname'  => '45.77.202.56',
    'username'  => 'root',
    'password'  => 'df02489cdda24fcda99e28baab8a4196',
    'database'  => 'gts',
    'port'      => 3306
    );
