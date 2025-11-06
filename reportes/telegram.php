<?php
$rootPath = '/var/www/html/mapeo';
include_once $rootPath . '/php/dbconnect.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function debugEcho($message, $data = null) {
   $datetime = date('Y-m-d H:i:s');
   echo "<div style='margin:10px;padding:10px;border:1px solid #ddd;'>";
   echo "<strong>[$datetime] $message</strong><br>";
   
   if ($data !== null) {
       echo "<pre style='background:#f5f5f5;padding:10px;'>";
       print_r($data);
       echo "</pre>";
   }
   echo "</div>";
}

function enviarAlertaTelegram($mensaje) {
   debugEcho("Iniciando envío de alerta Telegram", ['mensaje' => $mensaje]);
   
   $bot_token = '7900304766:AAHaVciIjC-rUYODNr82dFWi3NbX13a36bA';
   $chat_id = '-4798508409';
   
   $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
   $params = [
       'chat_id' => $chat_id,
       'text' => $mensaje,
       'parse_mode' => 'HTML'
   ];
   
   debugEcho("Configuración de la petición", ['url' => $url, 'params' => $params]);
   
   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, $url);
   curl_setopt($ch, CURLOPT_POST, 1);
   curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
   
   $result = curl_exec($ch);
   
   if($result === false) {
       debugEcho("❌ Error en curl", ['error' => curl_error($ch)]);
   } else {
       debugEcho("✅ Respuesta de Telegram", ['response' => $result]);
   }
   
   curl_close($ch);
   return $result;
}

debugEcho("🚀 Iniciando script de alertas");

$sql = "SELECT 
   v.idvehiculo,
   v.padron,
   v.placa,
   v.terminal,
   CASE 
       WHEN v.idruta = '25' THEN '4210'
       WHEN v.idruta = '24' THEN 'IM-57'
       ELSE v.idruta 
   END as ruta,
   v.ac_hora as hora_despacho,
   lp.timestamp as ultimo_reporte,
   UNIX_TIMESTAMP() - lp.timestamp as tiempo_desconectado
FROM tblvehiculo v
JOIN lastPosition lp ON v.idgps = lp.deviceID
WHERE v.ac_estado = 1 
   AND (UNIX_TIMESTAMP() - lp.timestamp) > 120
   AND v.t_servidor = 12 
   AND v.estado = 1 
   AND v.eliminado = 1
   AND DATE(v.ac_hora) = CURDATE()
   AND TIME(v.ac_hora) >= TIME(DATE_SUB(NOW(), INTERVAL 1 HOUR))
   AND TIME(v.ac_hora) <= CURRENT_TIME()
   AND NOT EXISTS (
       SELECT 1 
       FROM alertas_enviadas ae 
       WHERE ae.idvehiculo = v.idvehiculo 
       AND ae.fecha_hora >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
       AND ae.tipo_alerta = 'DESCONEXION'
   )";

debugEcho("🔍 Ejecutando consulta SQL", ['sql' => $sql]);

$result = $con->query($sql);

if(!$result) {
   debugEcho("❌ Error en consulta SQL", ['error' => $con->error]);
   die("Error en consulta");
}

while($row = $result->fetch_assoc()) {
   debugEcho("🚌 Procesando vehículo", $row);
   
   $mensaje = "🔴 ALERTA DE DESCONEXIÓN\n\n";
   $mensaje .= "🚌 Padrón: {$row['padron']}\n";
   $mensaje .= "🔢 Placa: {$row['placa']}\n";
   $mensaje .= "🛣️ Ruta: {$row['ruta']}\n";
   $mensaje .= "🏁 Terminal: {$row['terminal']}\n";
   $mensaje .= "🕒 Hora Despacho: " . ($row['hora_despacho'] ? date('Y-m-d H:i:s', strtotime($row['hora_despacho'])) : 'No disponible') . "\n";
   $mensaje .= "⏰ Tiempo Desconectado: " . gmdate("H:i:s", $row['tiempo_desconectado']);
   
   debugEcho("📝 Mensaje preparado", ['mensaje' => $mensaje]);
   
   $envio = enviarAlertaTelegram($mensaje);
   
   if($envio) {
       $insert_sql = "INSERT INTO alertas_enviadas 
                     (idvehiculo, tipo_alerta, fecha_hora, medio_envio, 
                      estado_envio, mensaje_enviado, timestamp_desconexion)
                     VALUES 
                     (?, 'DESCONEXION', NOW(), 'TELEGRAM', 1, ?, ?)";
       
       $stmt = $con->prepare($insert_sql);
       $stmt->bind_param("ssi", 
           $row['idvehiculo'], 
           $mensaje, 
           $row['ultimo_reporte']
       );
       
       if($stmt->execute()) {
           debugEcho("✅ Alerta registrada en base de datos");
       } else {
           debugEcho("❌ Error al registrar alerta", ['error' => $stmt->error]);
       }
       
       $stmt->close();
   }
}

debugEcho("🏁 Script finalizado");
?>

<style>
body {
   font-family: Arial, sans-serif;
   padding: 20px;
   background: #f0f0f0;
}
</style>