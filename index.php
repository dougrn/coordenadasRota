<?php

declare(strict_types=1);

// Carregar variáveis de ambiente
loadEnv(__DIR__ . '/.env');

header('Content-Type: application/json; charset=utf-8');

try {
    $input = readInput();
    [$originLat, $originLng, $destinationLat, $destinationLng] = normalizeCoordinates($input);

    $routes = fetchRoutes($originLat, $originLng, $destinationLat, $destinationLng);

    echo json_encode($routes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $throwable) {
    http_response_code(400);

    echo json_encode([
        'error' => $throwable->getMessage(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function readInput(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
    $rawBody = file_get_contents('php://input');

    if ($rawBody !== false && str_contains(strtolower($contentType), 'application/json') && trim($rawBody) !== '') {
        $decoded = json_decode($rawBody, true);

        if (!is_array($decoded)) {
            throw new InvalidArgumentException('JSON inválido.');
        }

        return $decoded;
    }

    return array_merge($_GET, $_POST);
}

function normalizeCoordinates(array $input): array
{
    if (isset($input['origin'], $input['destination']) && is_array($input['origin']) && is_array($input['destination'])) {
        $originLat = $input['origin']['lat'] ?? null;
        $originLng = $input['origin']['lng'] ?? ($input['origin']['lon'] ?? null);
        $destinationLat = $input['destination']['lat'] ?? null;
        $destinationLng = $input['destination']['lng'] ?? ($input['destination']['lon'] ?? null);
    } else {
        $originLat = $input['origin_lat'] ?? $input['lat1'] ?? $input['from_lat'] ?? null;
        $originLng = $input['origin_lng'] ?? $input['origin_lon'] ?? $input['lon1'] ?? $input['lng1'] ?? $input['from_lng'] ?? $input['from_lon'] ?? null;
        $destinationLat = $input['destination_lat'] ?? $input['lat2'] ?? $input['to_lat'] ?? null;
        $destinationLng = $input['destination_lng'] ?? $input['destination_lon'] ?? $input['lon2'] ?? $input['lng2'] ?? $input['to_lng'] ?? $input['to_lon'] ?? null;
    }

    foreach ([
        'origem latitude' => $originLat,
        'origem longitude' => $originLng,
        'destino latitude' => $destinationLat,
        'destino longitude' => $destinationLng,
    ] as $label => $value) {
        if ($value === null || $value === '') {
            throw new InvalidArgumentException("Informe {$label}.");
        }
        if (!is_numeric($value)) {
            throw new InvalidArgumentException("{$label} deve ser numérico.");
        }
    }

    return [
        (float) $originLat,
        (float) $originLng,
        (float) $destinationLat,
        (float) $destinationLng,
    ];
}

function fetchRoutes(float $originLat, float $originLng, float $destinationLat, float $destinationLng): array
{
    $apiKey = getenv('GOOGLE_MAPS_API_KEY');

    if (!$apiKey || $apiKey === '') {
        throw new RuntimeException('Chave da API do Google Maps não configurada. Insira a chave no arquivo .env');
    }

    $url = 'https://routes.googleapis.com/directions/v2:computeRoutes';
    
    $payload = [
        'origin' => [
            'location' => [
                'latLng' => [
                    'latitude' => $originLat,
                    'longitude' => $originLng,
                ],
            ],
        ],
        'destination' => [
            'location' => [
                'latLng' => [
                    'latitude' => $destinationLat,
                    'longitude' => $destinationLng,
                ],
            ],
        ],
        'computeAlternativeRoutes' => true,
    ];

    $response = httpPostJson($url, $payload, $apiKey);

    if (!isset($response['routes']) || !is_array($response['routes']) || $response['routes'] === []) {
        throw new RuntimeException('Nenhuma rota encontrada para as coordenadas informadas.');
    }

    $distances = [];

    foreach ($response['routes'] as $route) {
        if (!isset($route['legs']) || !is_array($route['legs'])) {
            continue;
        }

        $totalDistance = 0;

        foreach ($route['legs'] as $leg) {
            if (!isset($leg['distanceMeters']) || !is_numeric($leg['distanceMeters'])) {
                continue;
            }

            $totalDistance += (float) $leg['distanceMeters'];
        }

        if ($totalDistance > 0) {
            $distances[] = round($totalDistance / 1000, 3);
        }
    }

    if ($distances === []) {
        throw new RuntimeException('A resposta da API de rotas não trouxe distância válida.');
    }

    sort($distances, SORT_NUMERIC);

    return $distances;
}

function loadEnv(string $filePath): void
{
    if (!file_exists($filePath)) {
        return;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ($key !== '') {
            putenv("$key=$value");
        }
    }
}

function httpPostJson(string $url, array $payload, string $apiKey): array
{
    $curl = curl_init($url);

    if ($curl === false) {
        throw new RuntimeException('Não foi possível inicializar a requisição HTTP.');
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_FAILONERROR => false,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-Goog-Api-Key: ' . $apiKey,
            'X-Goog-FieldMask: routes',
        ],
    ]);

    $body = curl_exec($curl);
    $curlError = curl_error($curl);
    $statusCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($body === false) {
        throw new RuntimeException('Erro ao consultar a API de rotas: ' . $curlError);
    }

    $decoded = json_decode($body, true);

    if (!is_array($decoded)) {
        throw new RuntimeException('Resposta inválida da API de rotas.');
    }

    if ($statusCode < 200 || $statusCode >= 300) {
        $message = $decoded['error']['message'] ?? 'Falha ao consultar a API de rotas.';
        throw new RuntimeException($message);
    }

    return $decoded;
}