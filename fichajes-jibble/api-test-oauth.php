<?php
header('Content-Type: application/json');

$api_key_id = '9279dc8a-905a-4dce-8b47-58f5034f4766';
$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';
$personId = '6b2a02c2-8942-43fe-839e-eace7c228802';

$body = array(
    'personId' => $personId,
    'clientType' => 'Web',
    'platform' => array(
        'clientVersion' => '1.0',
        'os' => 'Web',
        'deviceModel' => 'Custom Web App',
        'deviceName' => 'XAMPP Kiosk'
    )
);

$tests = array();
$url = 'https://time-tracking.prod.jibble.io/v1/TimeEntries';

// Test 1: Bearer con solo el secret
$tests[] = testAuth('Bearer con SECRET solamente', array(
    'Authorization: Bearer ' . $api_key_secret
));

// Test 2: Bearer con ID:SECRET en base64 (Basic Auth style)
$basic_auth = base64_encode($api_key_id . ':' . $api_key_secret);
$tests[] = testAuth('Basic Auth (ID:SECRET base64)', array(
    'Authorization: Basic ' . $basic_auth
));

// Test 3: Bearer con ID:SECRET sin base64
$tests[] = testAuth('Bearer con ID:SECRET', array(
    'Authorization: Bearer ' . $api_key_id . ':' . $api_key_secret
));

// Test 4: API Key como header personalizado
$tests[] = testAuth('X-API-Key header con SECRET', array(
    'X-API-Key: ' . $api_key_secret
));

// Test 5: API Key como header personalizado con ID
$tests[] = testAuth('X-API-Key header con ID', array(
    'X-API-Key: ' . $api_key_id
));

// Test 6: Ambos headers
$tests[] = testAuth('Bearer + X-API-Key', array(
    'Authorization: Bearer ' . $api_key_secret,
    'X-API-Key: ' . $api_key_id
));

// Test 7: Client-Id y Client-Secret como headers
$tests[] = testAuth('Client-Id y Client-Secret headers', array(
    'Client-Id: ' . $api_key_id,
    'Client-Secret: ' . $api_key_secret
));

echo json_encode(array('tests' => $tests), JSON_PRETTY_PRINT);

function testAuth($description, $auth_headers) {
    global $url, $body;
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    
    $headers = array_merge(
        $auth_headers,
        array('Content-Type: application/json', 'Accept: application/json')
    );
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return array(
        'description' => $description,
        'code' => $code,
        'response' => substr($response, 0, 500),
        'success' => ($code >= 200 && $code < 300),
        'auth_valid' => ($code !== 401 && $code !== 403)
    );
}
?>