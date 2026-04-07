<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

$endpoint = 'https://remax.com.mx/map/FetchMapData';

// Campos que aceptamos reenviar al endpoint remoto.
$allowedFields = [
    'oficina_id',
    'moneda',
    'operacion',
    'tipo',
    'agente_id',
    'estado_id',
    'ciudad_id',
    'colonia_id',
    'municipio_id',
    'search',
    'preciodesde',
    'preciohasta',
    'maxLat',
    'minLat',
    'maxLng',
    'minLng',
];

$payload = [];
foreach ($allowedFields as $field) {
    if (isset($_REQUEST[$field]) && $_REQUEST[$field] !== '') {
        $payload[$field] = (string) $_REQUEST[$field];
    }
}

if (!isset($payload['oficina_id'])) {
    $payload['oficina_id'] = '449';
}

if (!isset($payload['moneda'])) {
    $payload['moneda'] = 'MXN';
}

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_POSTFIELDS => http_build_query($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
    ],
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
]);

$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'No se pudo consultar FetchMapData',
        'detail' => $curlError,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code($httpCode > 0 ? $httpCode : 200);
echo $response;

