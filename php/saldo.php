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
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->baseUrl,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Origin: https://clientes.inkacel.com',
                'Referer: https://clientes.inkacel.com/mi-lista-numeros/'
            ],
            CURLOPT_COOKIE => $this->cookies
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => true, 'message' => $error];
        }
        
        return json_decode($response, true);
    }

    public function consultarMasivo($data) {
        $resultados = [];
        foreach ($data as $id => $info) {
            $placa = $info[0];
            $msisdn = $info[1];
            
            // Agregamos un pequeño delay para no sobrecargar el servidor
            usleep(200000); // 200ms delay
            
            $resultado = $this->consultarSaldo('170773207', $msisdn);
            
            $resultados[$id] = [
                'placa' => $placa,
                'msisdn' => $msisdn,
                'datos' => isset($resultado['balances']) ? $resultado['balances']['datos'] : 'Error',
                'error' => isset($resultado['error_msg']) ? $resultado['error_msg'] : ''
            ];
            
            // Mostrar progreso
            echo "Procesando {$placa}: {$msisdn}\n";
        }
        
        return $resultados;
    }
}

// Tus datos del array
$data = [
    1 => ['AXN-715', '51938017486'],
    3 => ['B3R-750', '51937805605'],
    4 => ['BDL-756', '51937816351'],
    5 => ['AXL-889', '51938017630'],
    6 => ['F1Q-804', '51937837460'],
    7 => ['F8N-701', '51937826021'],
    8 => ['A9H-717', '51938017628'],
    9 => ['A6D-702', '51938017473'],
    10 => ['BDO-799', '51937804094'],
    11 => ['B5S-783', '51937804129'],
    12 => ['AXN-854', '51938017594'],
    13 => ['AXL-837', '51938017474'],
    14 => ['B7P-961', '51937826093'],
    18 => ['AXL-838', '51937877356'],
    19 => ['AXL-814', '51938017485'],
    20 => ['AXL-870', '51938017627'],
    21 => ['B8C-778', '51938028844'],
    22 => ['AXL-896', '51937876751'],
    24 => ['AXN-712', '51938017138'],
    25 => ['F5Q-864', '51937800019'],
    26 => ['A5B-731', '51937879481'],
    27 => ['A4W-739', '51937885518'],
    28 => ['AXL-836', '51937844978'],
    30 => ['BDX-745', '51937804022'],
    31 => ['AXL-833', '51938017469'],
    32 => ['C1A-786', '51935032829'],
    33 => ['AXL-815', '51938081074'],
    34 => ['A6K-785', '51938047119'],
    36 => ['F1U851', '51937856270'],
    37 => ['A9J-769', '51937856818'],
    38 => ['A2E-755', '51938017467'],
    40 => ['B6S-775', '51938017484'],
    41 => ['B3C-714', '51937802412'],
    44 => ['AXL-871', '51937831013'],
    45 => ['F1J-766', '51937829970'],
    47 => ['B2E-738', '51938097100'],
    48 => ['B3U-730', '51937836875'],
    50 => ['AYY-867', '51937884898'],
    51 => ['A7L-798', '51938017475'],
    52 => ['AXH-912', '51937876279'],
    53 => ['B2W-713', '51925033419'],
    56 => ['F2G-873', '51938047127'],
    58 => ['A9K-759', '51938047117'],
    59 => ['B9B-959', '51938093481'],
    61 => ['F8J-733', '51937800254'],
    62 => ['A3S-752', '51938086062'],
    63 => ['B2G-797', '51938017459'],
    64 => ['H1P-777', '51938097098'],
    68 => ['BER-713', '51938017483'],
    69 => ['A4R-790', '51938017593'],
    70 => ['AXM-806', '51938017629'],
    73 => ['F5P-813', '51937824291'],
    74 => ['BEQ-835', '51938047128'],
    75 => ['A8Z-700', '51937838952'],
    77 => ['F6B-119', '51938017488'],
    78 => ['A2E-708', '51937836294'],
    79 => ['AXL-834', '51938017491'],
    80 => ['A1C-792', '51938017632'],
    82 => ['B7M-719', '51937804070'],
    86 => ['AHV-828', '51937803959'],
    87 => ['D8L-736', '51937885365'],
    88 => ['A6R-729', '51937870699'],
    89 => ['BET-884', '51938032971'],
    90 => ['A9L-716', '51937839816'],
    91 => ['F8T-702', '51938001544'],
    92 => ['F8V-779', '51938068688'],
    94 => ['A3O-711', '51937885388'],
    97 => ['B3E-728', '51938017591'],
    98 => ['F9B-802', '51938068769'],
    99 => ['A2M-706', '51938017480'],
    100 => ['CJI-261', '51937862103'],
    101 => ['B5M-769', '51915126507'],
    102 => ['B8H-770', '51937841610'],
    105 => ['F1J-739', '51938061610'],
    106 => ['A4U-746', '51937844053'],
    107 => ['B4E-789', '51938044740'],
    108 => ['F5P-846', '51938081058'],
    111 => ['A2O-718', '51937866972'],
    113 => ['A1U-701', '51937886066'],
    114 => ['A2G-711', '51937801161'],
    115 => ['A2G-712', '51937824937'],
    116 => ['A0A-738', '51937817819'],
    117 => ['B9V-768', '51938068915'],
    120 => ['A9N-760', '51937876317'],
    124 => ['S1B-785', '51937871256'],
    125 => ['A6F-700', '51937878039'],
    129 => ['CMP-417', '51926112272'],
    130 => ['F5Q-912', '51938017601'],
    131 => ['A2F-798', '51938044704'],
    132 => ['A4K-783', '51937824326'],
    135 => ['P2U-761', '51937877669'],
    136 => ['A1Q-772', '51937877369'],
    138 => ['ALI-784', '51938061510'],
    141 => ['F2Y-836', '51933827131'],
    142 => ['P2W-875', '51937877355'],
    143 => ['A0I-726', '51937820060'],
    146 => ['ARD-713', '51938017137'],
    147 => ['ARC-926', '51937804073'],
    148 => ['ARD-860', '51938017588'],
    149 => ['ARC-929', '51938017477'],
    150 => ['ARC-933', '51937870778'],
    151 => ['A6U-797', '51937824319'],
    155 => ['B1P-740', '51937804143'],
    156 => ['AXA-931', '51938017479'],
    157 => ['AXB-794', '51938017468'],
    158 => ['AZA-789', '51937803972'],
    160 => ['A6C-700', '51938017492'],
    162 => ['B3A-795', '51937835397'],
    164 => ['A4I-749', '51937826175'],
    166 => ['BZC-200', '51938047099'],
    167 => ['D3P-745', '51937835024'],
    173 => ['AXI838', '51937833531'],
    177 => ['A0B-724', '51938044974'],
    179 => ['CEB-499', '51937882571'],
];


// Configura tus cookies de sesión
$cookies = 'wordpress_logged_in_13c75a4d7be08a8ddc409a5712c81635=SMARTINDUSTRY%7C1735311196%7CkpA4R19ApBbetgsxmArsv3ByZu0DaK5nVxRx8J4UK0k%7C0c37b7b465ce9a788e42384ea6c9d4cc4b9462dc075f9d0cbcdec352974eabd4; wfwaf-authcookie-36d43c3d7b59dd25d7094f0188bac426=7367%7C%7C8f8b419fdf6c7110269aafb4038fe36b5fe04c0503dd386bfcd87eb98980097a';

// Crear instancia de la API
$api = new InkacelAPI($cookies);

// Realizar consulta masiva
$resultados = $api->consultarMasivo($data);

// Mostrar resultados
echo "\nResultados:\n";
echo str_repeat('-', 50) . "\n";
echo sprintf("%-10s %-15s %-10s %s\n", 'Placa', 'Número', 'Datos MB', 'Error');
echo str_repeat('-', 50) . "\n";

foreach ($resultados as $resultado) {
    echo sprintf("%-10s %-15s %-10s %s\n",
        $resultado['placa'],
        $resultado['msisdn'],
        $resultado['datos'],
        $resultado['error']
    );
}

// Opcionalmente, guardar en CSV
$fp = fopen('resultados_consulta.csv', 'w');
fputcsv($fp, ['Placa', 'Número', 'Datos MB', 'Error']);
foreach ($resultados as $resultado) {
    fputcsv($fp, [
        $resultado['placa'],
        $resultado['msisdn'],
        $resultado['datos'],
        $resultado['error']
    ]);
}
fclose($fp);

?>