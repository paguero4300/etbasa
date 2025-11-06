<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'GestorGeocerca.php';

try {
    $gestor = new GestorGeocerca();
    $gestor->procesarVehiculos();

    // Generar reporte del día
    $reporte = $gestor->generarReporte();

    // Encabezado del reporte
    echo "<br>";
    echo "==========================================<br>";
    echo "     REPORTE DE TIEMPOS EN GRIFOS       <br>";
    echo "         " . date('d/m/Y') . "          <br>";
    echo "==========================================<br><br>";

    $totalRegistros = 0;

    while ($row = $reporte->fetch_assoc()) {
        echo "📍 REGISTRO #" . (++$totalRegistros) . "<br>";
        echo "------------------------------------------<br>";
        echo "🚗 Placa:        " . str_pad($row['placa'], 15) . "<br>";
        echo "⛽ Grifo:        " . str_pad($row['grifo'], 15) . "<br>";
        echo "🕒 Entrada:      " . str_pad($row['tiempo_entrada'], 15) . "<br>";
        echo "🕕 Salida:       " . str_pad($row['tiempo_salida'], 15) . "<br>";
        echo "⏱️  Tiempo total: " . str_pad(gmdate("H:i:s", $row['tiempo_estadia']), 15) . "<br>";
        echo "------------------------------------------<br><br>";
    }

    // Pie del reporte
    echo "==========================================<br>";
    echo "Total de registros: $totalRegistros<br>";
    echo "Reporte generado: " . date('d/m/Y H:i:s') . "<br>";
    echo "==========================================<br>";
} catch (Exception $e) {
    echo "<br>❌ ERROR EN EL SISTEMA<br>";
    echo "==========================================<br>";
    echo "Mensaje: " . $e->getMessage() . "<br>";
    echo "Tiempo: " . date('d/m/Y H:i:s') . "<br>";
    echo "==========================================<br>";
    error_log("Error en geocerca: " . $e->getMessage());
}
