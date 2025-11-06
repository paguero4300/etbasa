<?php

$config = [
    'host' => 'localhost',
    'dbname' => 'gts',
    'user' => 'root',
    'password' => 'df02489cdda24fcda99e28baab8a4196'
];

function writeLog($message)
{
    $date = date('Y-m-d H:i:s');
    $logMessage = "[$date] $message\n";
    file_put_contents(__DIR__ . '/desvio_monitor.log', $logMessage, FILE_APPEND);
}

try {
    // Conexion a la base de datos
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8";
    $pdo = new PDO($dsn, $config['user'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta SQL optimizada para detectar desvíos
    $sql = "
    INSERT INTO tbl_desvios_ruta 
        (idruta, padron, placa, sentido, latitud, longitud, fecha_hora_desvio)
    SELECT 
        v.idruta,
        v.padron,
        v.placa,
        v.ac_sentido,
        pos.latitude AS pos_lat,
        pos.longitude AS pos_lon,
        NOW()
    FROM tblvehiculo v
    JOIN lastPosition pos ON v.idgps = pos.deviceID
    LEFT JOIN (
        SELECT 
            idruta,
            sentido,
            MIN(latitud) - 0.001 as min_lat,
            MAX(latitud) + 0.001 as max_lat,
            MIN(longitud) - 0.001 as min_lon,
            MAX(longitud) + 0.001 as max_lon
        FROM tblrecorrido
        WHERE idruta IN (24, 25)
        GROUP BY idruta, sentido
    ) r ON v.idruta = r.idruta 
        AND (
            (v.ac_sentido = 'A' AND r.sentido = 1) OR 
            (v.ac_sentido = 'B' AND r.sentido = 2)
        )
    WHERE 
        v.idruta IN (24, 25)
        AND v.ac_estado = 1
        AND v.uf_trabajo = CURDATE()
        AND v.ac_sentido IN ('A', 'B')
        AND v.estado = 1
        AND v.eliminado = 1 
        AND pos.speedKPH > 0
        AND (
            pos.latitude < r.min_lat OR 
            pos.latitude > r.max_lat OR
            pos.longitude < r.min_lon OR 
            pos.longitude > r.max_lon
        )";

    // Ejecutar la consulta
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    // Registrar éxito
    $rowCount = $stmt->rowCount();
    writeLog("Verificacion completada. Se detectaron {$rowCount} desvios.");
} catch (PDOException $e) {
    // Registrar error de base de datos
    writeLog("Error en la base de datos: " . $e->getMessage());
} catch (Exception $e) {
    // Registrar otros errores
    writeLog("Error general: " . $e->getMessage());
}
