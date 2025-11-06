<?php
class Logger
{
    private $logFile;

    public function __construct($filename = 'geocerca.log')
    {
        $this->logFile = dirname(__FILE__) . '/logs/' . $filename;

        // Crear directorio de logs si no existe
        if (!is_dir(dirname($this->logFile))) {
            mkdir(dirname($this->logFile), 0777, true);
        }
    }

    public function log($mensaje, $tipo = 'INFO')
    {
        $log = date('Y-m-d H:i:s') . " | $tipo | $mensaje\n";
        file_put_contents($this->logFile, $log, FILE_APPEND);
    }
}
