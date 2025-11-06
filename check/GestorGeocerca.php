<?php
require_once 'config.php';
require_once 'calcular_distancia.php';
require_once 'Logger.php';

class GestorGeocerca
{
    private $conexion;
    private $logger;

    public function __construct()
    {
        $this->conectarDB();
        $this->logger = new Logger();
    }

    private function conectarDB()
    {
        try {
            $this->conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }

            $this->conexion->set_charset("utf8mb4");
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        } catch (Exception $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function procesarVehiculos()
    {
        try {
            $sql = "
               SELECT 
                   ve.idvehiculo AS idvehiculo,
                   ve.placa,
                   pos.latitude AS latitud,
                   pos.longitude AS longitud,
                   pos.speedKPH AS velocidad,
                   FROM_UNIXTIME(pos.timestamp) AS tiempo_gps,
                   g.id AS idgeocerca,
                   g.nombre AS nombre_grifo,
                   g.latitud AS geocerca_lat,
                   g.longitud AS geocerca_lon,
                   g.radio AS geocerca_radio,
                   (
                       SELECT COUNT(*) 
                       FROM lastPosition pos2 
                       JOIN tblvehiculo ve2 ON ve2.idgps = pos2.deviceID 
                       WHERE ve2.idvehiculo = ve.idvehiculo 
                       AND pos2.speedKPH <= 5 
                       AND TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(pos2.timestamp), NOW()) <= 120
                   ) as lecturas_detenido
               FROM 
                   tblvehiculo ve
               JOIN 
                   lastPosition pos ON ve.idgps = pos.deviceID
               CROSS JOIN 
                   grifos g
               WHERE 
                   ve.idruta IN (24, 25)
                   AND ve.estado = 1
                   AND ve.eliminado = 1
                   AND ve.uf_trabajo BETWEEN CURDATE() AND CURDATE() + INTERVAL 1 DAY
                   AND TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(pos.timestamp), NOW()) <= 120
                   AND pos.speedKPH <= 5
               HAVING lecturas_detenido >= 3";

            $resultado = $this->conexion->query($sql);

            if (!$resultado) {
                throw new Exception("Error en la consulta: " . $this->conexion->error);
            }

            while ($vehiculo = $resultado->fetch_assoc()) {
                $this->procesarPosicion($vehiculo);
            }

            $resultado->free();
        } catch (Exception $e) {
            $this->logger->log("Error en procesarVehiculos: " . $e->getMessage(), 'ERROR');
            throw $e;
        }
    }

    private function procesarPosicion($datos)
    {
        try {
            if (!$this->datosValidos($datos)) {
                throw new Exception("Datos de posición incompletos");
            }

            $distancia = calcularDistancia(
                $datos['latitud'],
                $datos['longitud'],
                $datos['geocerca_lat'],
                $datos['geocerca_lon']
            );

            $radioConBuffer = $datos['geocerca_radio'] + 5;

            if ($distancia <= $radioConBuffer && $datos['velocidad'] <= 5 && $datos['lecturas_detenido'] >= 3) {
                $this->manejarEntrada($datos);
            } else if ($distancia > $radioConBuffer || $datos['velocidad'] > 5) {
                $this->manejarSalida($datos);
            }
        } catch (Exception $e) {
            $this->logger->log("Error en procesarPosicion: " . $e->getMessage(), 'ERROR');
        }
    }

    private function datosValidos($datos)
    {
        $camposRequeridos = ['latitud', 'longitud', 'geocerca_lat', 'geocerca_lon', 'velocidad', 'lecturas_detenido'];
        foreach ($camposRequeridos as $campo) {
            if (!isset($datos[$campo])) {
                return false;
            }
        }
        return true;
    }

    private function manejarEntrada($datos)
    {
        try {
            if ($this->existeEntradaReciente($datos['idvehiculo'], $datos['idgeocerca'])) {
                return;
            }

            $sql = "INSERT INTO eventos_geocerca 
                   (idvehiculo, idgeocerca, tiempo_entrada, velocidad_entrada) 
                   VALUES (?, ?, NOW(), ?)";

            $stmt = $this->conexion->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparando la consulta: " . $this->conexion->error);
            }

            $stmt->bind_param(
                'iid',
                $datos['idvehiculo'],
                $datos['idgeocerca'],
                $datos['velocidad']
            );

            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando la consulta: " . $stmt->error);
            }

            $this->logger->log(
                "Entrada registrada - Vehículo: {$datos['placa']}, Grifo: {$datos['nombre_grifo']}"
            );

            $stmt->close();
        } catch (Exception $e) {
            $this->logger->log("Error en manejarEntrada: " . $e->getMessage(), 'ERROR');
        }
    }

    private function manejarSalida($datos)
    {
        try {
            $sql = "SELECT id, tiempo_entrada 
                   FROM eventos_geocerca 
                   WHERE idvehiculo = ? 
                   AND idgeocerca = ? 
                   AND estado = 'activo'";

            $stmt = $this->conexion->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparando la consulta: " . $this->conexion->error);
            }

            $stmt->bind_param('ii', $datos['idvehiculo'], $datos['idgeocerca']);

            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando la consulta: " . $stmt->error);
            }

            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                $entrada = $resultado->fetch_assoc();
                $tiempoEstadia = time() - strtotime($entrada['tiempo_entrada']);

                $sql = "UPDATE eventos_geocerca 
                       SET tiempo_salida = NOW(),
                           tiempo_estadia = ?,
                           velocidad_salida = ?,
                           estado = 'completado'
                       WHERE id = ?";

                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param(
                    'idi',
                    $tiempoEstadia,
                    $datos['velocidad'],
                    $entrada['id']
                );

                if ($stmt->execute()) {
                    $this->logger->log(
                        "Salida registrada - Vehículo: {$datos['placa']}, " .
                            "Grifo: {$datos['nombre_grifo']}, " .
                            "Tiempo: " . $this->formatearTiempo($tiempoEstadia)
                    );
                }
            }

            $stmt->close();
        } catch (Exception $e) {
            $this->logger->log("Error en manejarSalida: " . $e->getMessage(), 'ERROR');
        }
    }

    private function existeEntradaReciente($idVehiculo, $idGeocerca)
    {
        try {
            $sql = "SELECT 1 
                   FROM eventos_geocerca 
                   WHERE idvehiculo = ? 
                   AND idgeocerca = ? 
                   AND estado = 'activo'
                   AND tiempo_entrada >= DATE_SUB(NOW(), INTERVAL 30 SECOND)";

            $stmt = $this->conexion->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparando la consulta: " . $this->conexion->error);
            }

            $stmt->bind_param('ii', $idVehiculo, $idGeocerca);

            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando la consulta: " . $stmt->error);
            }

            $resultado = $stmt->get_result();
            $existe = $resultado->num_rows > 0;

            $stmt->close();

            return $existe;
        } catch (Exception $e) {
            $this->logger->log("Error en existeEntradaReciente: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    private function formatearTiempo($segundos)
    {
        $horas = floor($segundos / 3600);
        $minutos = floor(($segundos % 3600) / 60);
        $segs = $segundos % 60;

        return sprintf("%02d:%02d:%02d", $horas, $minutos, $segs);
    }

    public function generarReporte($fecha = null)
    {
        try {
            if (!$fecha) {
                $fecha = date('Y-m-d');
            }

            $sql = "SELECT 
                       v.placa,
                       g.nombre AS grifo,
                       e.tiempo_entrada,
                       e.tiempo_salida,
                       e.tiempo_estadia,
                       e.velocidad_entrada,
                       e.velocidad_salida
                   FROM eventos_geocerca e
                   JOIN tblvehiculo v ON e.idvehiculo = v.idvehiculo
                   JOIN grifos g ON e.idgeocerca = g.id
                   WHERE DATE(e.tiempo_entrada) = ?
                   AND e.estado = 'completado'
                   ORDER BY v.placa, e.tiempo_entrada";

            $stmt = $this->conexion->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparando la consulta: " . $this->conexion->error);
            }

            $stmt->bind_param('s', $fecha);

            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando la consulta: " . $stmt->error);
            }

            return $stmt->get_result();
        } catch (Exception $e) {
            $this->logger->log("Error en generarReporte: " . $e->getMessage(), 'ERROR');
            throw $e;
        }
    }

    public function __destruct()
    {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}
