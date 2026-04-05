<?php
/**
 * Exemplo: PHP com cURL
 * Executar: php example.php
 */

$apiUrl = "http://localhost:8001/index.php";

$payload = [
    'origin' => [
        'lat' => -26.3061504,
        'lng' => -49.5484928
    ],
    'destination' => [
        'lat' => -25.09911607451267,
        'lng' => -50.15834329783144
    ]
];

try {
    $curl = curl_init($apiUrl);

    if ($curl === false) {
        throw new RuntimeException('Falha ao inicializar cURL');
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT => 10,
    ]);

    $response = curl_exec($curl);
    $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($response === false) {
        throw new RuntimeException('Erro na requisição HTTP');
    }

    if ($httpCode >= 400) {
        throw new RuntimeException("Erro HTTP {$httpCode}: {$response}");
    }

    $routes = json_decode($response, true);

    if (!is_array($routes)) {
        throw new RuntimeException('Resposta inválida da API');
    }

    echo "✓ Sucesso! Encontradas " . count($routes) . " rota(s):\n";
    foreach ($routes as $index => $distance) {
        echo "  Rota " . ($index + 1) . ": {$distance} km\n";
    }

} catch (Throwable $error) {
    echo "✗ Erro: " . $error->getMessage() . "\n";
    exit(1);
}
