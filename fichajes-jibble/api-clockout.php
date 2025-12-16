<?php
header('Content-Type: application/json');

// Tu API Key
$api_key_id = '9279dc8a-905a-4dce-8b47-58f5034f4766';
$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';

// 1. Obtener token OAuth
$token_url = 'https://identity.prod.jibble.io/connect/token';
$post_data = 'grant_type=client_credentials&client_id=' . $api_key_id . '&client_secret=' . $api_key_secret;

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Accept: application/json',
    'Content-Type: application/x-www-form-urlencoded'
));

$token_response = curl_exec($ch);
$token_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($token_code !== 200) {
    http_response_code(500);
    echo json_encode(array('error' => 'Failed to obtain OAuth token'));
    exit;
}

$token_json = json_decode($token_response, true);
$access_token = $token_json['access_token'];

// 2. Obtener personId del frontend
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || empty($data['personId'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Missing personId'));
    exit;
}

$personId = $data['personId'];

// 3. Simplemente crear un nuevo TimeEntry de tipo "Out"
// La API de Jibble automáticamente cierra el último "In" activo
$body = array(
    'personId' => $personId,
    'type' => 'Out',
    'clientType' => 'Web',
    'platform' => array(
        'clientVersion' => '1.0',
        'os' => 'Web',
        'deviceModel' => 'Custom Web App',
        'deviceName' => 'XAMPP Kiosk'
    )
);

$clock_url = 'https://time-tracking.prod.jibble.io/v1/TimeEntries';

$ch = curl_init($clock_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $access_token,
    'Content-Type: application/json',
    'Accept: application/json'
));

$response_body = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

// 4. Respuesta
if ($httpCode >= 200 && $httpCode < 300) {
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'message' => '¡Fichaje de salida exitoso!',
        'timestamp' => date('Y-m-d H:i:s')
    ));
} else {
    http_response_code($httpCode);
    $response_data = json_decode($response_body, true);
    echo json_encode(array(
        'success' => false,
        'error' => isset($response_data['error']['message']) ? $response_data['error']['message'] : 'Clock-out failed',
        'code' => $httpCode,
        'details' => $response_body,
        'curl_error' => $curl_error
    ));
}
?>