<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

$propiedadId = isset($_REQUEST['propiedad_id']) ? trim((string) $_REQUEST['propiedad_id']) : '';
if ($propiedadId === '' || !preg_match('/^\d+$/', $propiedadId)) {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'propiedad_id invalido',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$endpoint = 'https://remax.com.mx/ajax/FetchPropiedadFlyerData/' . rawurlencode($propiedadId);

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_POSTFIELDS => '',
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
        'error' => 'No se pudo consultar FetchPropiedadFlyerData',
        'detail' => $curlError,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code($httpCode > 0 ? $httpCode : 200);
echo $response;

