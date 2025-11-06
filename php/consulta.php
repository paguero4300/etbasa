<?php
class InkacelAPI {
    private $baseUrl = 'https://clientes.inkacel.com/wp-content/inkacel/pasarelaESBEmpresas.php';
    private $cookies;
    
    public function __construct($cookies) {
        $this->cookies = $cookies;
    }
    
    public function consultarSaldo($subscriber, $msisdn) {
        $ch = curl_init();
        
        $postData = http_build_query([
            'subscriber' => $subscriber,
            'msisdn' => $msisdn
        ]);
        
        $headers = [
            'Content-Type: application/x-www-form-urlencoded',
            'Origin: https://clientes.inkacel.com',
            'Referer: https://clientes.inkacel.com/mi-lista-numeros/',
            'Cache-Control: no-cache',
            'Pragma: no-cache',
            'X-Requested-With: XMLHttpRequest'
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->baseUrl,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FRESH_CONNECT => true,
            CURLOPT_FORBID_REUSE => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_COOKIE => $this->cookies,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ]);
        
        $response = curl_exec($ch);
        
        if(curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'error_msg' => $error];
        }
        
        curl_close($ch);
        
        error_log("Response for msisdn $msisdn: " . $response);
        
        $resultado = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => true, 'error_msg' => 'Error decodificando respuesta'];
        }
        
        return $resultado;
    }
}

$cookies = 'wordpress_logged_in_13c75a4d7be08a8ddc409a5712c81635=SMARTINDUSTRY%7C1735311196%7CkpA4R19ApBbetgsxmArsv3ByZu0DaK5nVxRx8J4UK0k%7C0c37b7b465ce9a788e42384ea6c9d4cc4b9462dc075f9d0cbcdec352974eabd4; wfwaf-authcookie-36d43c3d7b59dd25d7094f0188bac426=7367%7C%7C8f8b419fdf6c7110269aafb4038fe36b5fe04c0503dd386bfcd87eb98980097a';

$api = new InkacelAPI($cookies);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consulta de Saldo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 0 20px;
            background-color: #f5f5f5;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        pre {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        input[type="text"] {
            padding: 8px;
            width: 200px;
            margin-right: 10px;
        }
        input[type="submit"] {
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Consulta de Saldo por Numero</h2>
    
    <form method="post">
        <input type="text" name="msisdn" placeholder="Ingrese numero de chip" required>
        <input type="submit" value="Consultar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $msisdn = $_POST['msisdn'];
        $resultado = $api->consultarSaldo('170773207', $msisdn);
        
        echo "<div class='result'>";
        echo "<h3>Respuesta completa del servidor:</h3>";
        echo "<pre>" . print_r($resultado, true) . "</pre>";
        
        if (isset($resultado['error']) && $resultado['error'] === false) {
            echo "<h3 class='success'>Resultados para: $msisdn</h3>";
            echo "<table>";
            echo "<tr><th>Parametro</th><th>Valor</th></tr>";
            echo "<tr><td>Datos disponibles</td><td>" . $resultado['balances']['datos'] . " MB</td></tr>";
            echo "<tr><td>SMS disponibles</td><td>" . $resultado['balances']['sms'] . "</td></tr>";
            echo "<tr><td>Saldo en soles</td><td>S/." . $resultado['balances']['soles'] . "</td></tr>";
            echo "<tr><td>Minutos disponibles</td><td>" . $resultado['balances']['minutos'] . "</td></tr>";
            echo "<tr><td>Tiempo de consulta</td><td>" . $resultado['time'] . "</td></tr>";
            echo "</table>";
        } else {
            echo "<p class='error'>Error: " . ($resultado['error_msg'] ?? 'Error desconocido') . "</p>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>