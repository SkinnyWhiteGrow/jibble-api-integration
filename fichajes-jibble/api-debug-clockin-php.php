<?php
header('Content-Type: application/json');

$client_id = 'd19d0057-4d8f-4b98-bc5d-07d62481d916';
$client_secret = '71DqFOp37NIY1uHWxzojd1SeN1eyac13FqTTSPLWWK6UxntX';

// 1. Obtener token
$token_url = 'https://identity.prod.jibble.io/connect/token';
$token_data = array(
    'grant_type' => 'client_credentials',
    'client_id' => $client_id,
    'client_secret' => $client_secret
);

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Accept: application/json',
    'Content-Type: application/x-www-form-urlencoded'
));

$token_response = curl_exec($ch);
curl_close($ch);
$token_json = json_decode($token_response, true);
$token = $token_json['access_token'];

// 2. IDs
$personId = '6b2a02c2-8942-43fe-839e-eace7c228802';
$organizationId = '3ad1f2a5-7f0a-4192-8f29-b99d1ced0c60';

// 3. Body base
$body = array(
    'personId' => $personId,
    'organizationId' => $organizationId,
    'clientType' => 'Web',
    'platform' => array(
        'clientVersion' => '1.0',
        'os' => 'Web',
        'deviceModel' => 'Custom Web App',
        'deviceName' => 'XAMPP Kiosk'
    )
);

// 4. Probar diferentes endpoints
$tests = array();

// Test 1
$tests[] = testEndpoint(
    'https://workspace.prod.jibble.io/v1/TimeEntries/ClockIn',
    'PUT',
    $body,
    $token
);

// Test 2
$tests[] = testEndpoint(
    'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn',
    'PUT',
    $body,
    $token
);

// Test 3
$tests[] = testEndpoint(
    'https://workspace.prod.jibble.io/v1/ClockIn',
    'PUT',
    $body,
    $token
);

// Test 4
$tests[] = testEndpoint(
    'https://workspace.prod.jibble.io/v1/TimeEntries/ClockIn',
    'POST',
    $body,
    $token
);

// Test 5
$body_with_type = $body;
$body_with_type['type'] = 'In';
$tests[] = testEndpoint(
    'https://workspace.prod.jibble.io/v1/TimeEntries',
    'POST',
    $body_with_type,
    $token
);

echo json_encode(array('tests' => $tests), JSON_PRETTY_PRINT);

function testEndpoint($url, $method, $body, $token) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
        'Accept: application/json'
    ));
    
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return array(
        'url' => $url,
        'method' => $method,
        'code' => $code,
        'response' => substr($response, 0, 500),
        'success' => ($code >= 200 && $code < 300)
    );
}
?>