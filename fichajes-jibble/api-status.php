<?php
header('Content-Type: application/json');

$api_key_id = '9279dc8a-905a-4dce-8b47-58f5034f4766';
$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';

// Obtener personId desde la petición
$input = file_get_contents('php://input');
$data = json_decode($input, true);
$personId = $data['personId'] ?? '6b2a02c2-8942-43fe-839e-eace7c228802';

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
$token_json = json_decode($token_response, true);
$access_token = $token_json['access_token'];
curl_close($ch);

// 2. Obtener el último TimeEntry de esta persona
$url = 'https://time-tracking.prod.jibble.io/v1/TimeEntries?$filter=personId%20eq%20' . $personId . '&$orderby=time%20desc&$top=1';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $access_token,
    'Accept: application/json'
));

$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code !== 200) {
    echo json_encode(array(
        'error' => 'Error al obtener estado',
        'code' => $code,
        'response' => $response
    ));
    exit;
}

$entries = json_decode($response, true);

if (empty($entries['value'])) {
    // No hay fichajes
    echo json_encode(array(
        'status' => 'out',
        'message' => 'Sin fichajes previos',
        'canClockIn' => true,
        'canClockOut' => false
    ));
    exit;
}

$lastEntry = $entries['value'][0];
$lastType = isset($lastEntry['type']) ? $lastEntry['type'] : null;
$lastTime = isset($lastEntry['time']) ? $lastEntry['time'] : null;

if (!$lastType || !$lastTime) {
    echo json_encode(array(
        'error' => 'Datos incompletos',
        'lastEntry' => $lastEntry
    ));
    exit;
}

if ($lastType === 'In') {
    // Último fichaje fue entrada, puede salir
    echo json_encode(array(
        'status' => 'in',
        'message' => 'Fichado desde ' . date('H:i', strtotime($lastTime)),
        'canClockIn' => false,
        'canClockOut' => true
    ));
} else {
    // Último fichaje fue salida, puede entrar
    echo json_encode(array(
        'status' => 'out',
        'message' => 'Última salida a las ' . date('H:i', strtotime($lastTime)),
        'canClockIn' => true,
        'canClockOut' => false
    ));
}
?>