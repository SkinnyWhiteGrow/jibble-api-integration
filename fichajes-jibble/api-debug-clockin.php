<?php
header('Content-Type: application/json');

$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';
$personId = '6b2a02c2-8942-43fe-839e-eace7c228802';

$body1 = array(
    'personId' => $personId,
    'clientType' => 'Web',
    'platform' => array(
        'clientVersion' => '1.0',
        'os' => 'Web',
        'deviceModel' => 'Custom Web App',
        'deviceName' => 'XAMPP Kiosk'
    )
);

$body2 = array(
    'personId' => $personId,
    'clientType' => 'Web',
    'clientVersion' => '1.0',
    'os' => 'Web',
    'deviceModel' => 'Custom Web App',
    'deviceName' => 'XAMPP Kiosk'
);

$body3 = array(
    'personId' => $personId
);

$tests = array();

// Test diferentes dominios y endpoints
$endpoints = array(
    array('url' => 'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'PUT', 'body' => $body1),
    array('url' => 'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'POST', 'body' => $body1),
    array('url' => 'https://workspace.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'PUT', 'body' => $body1),
    array('url' => 'https://workspace.prod.jibble.io/v1/ClockIn', 'method' => 'POST', 'body' => $body1),
    array('url' => 'https://time-tracking.prod.jibble.io/v1/ClockIn', 'method' => 'POST', 'body' => $body1),
    array('url' => 'https://time-tracking.prod.jibble.io/v1/TimeEntries', 'method' => 'POST', 'body' => $body1),
    array('url' => 'https://workspace.prod.jibble.io/v1/TimeEntries', 'method' => 'POST', 'body' => $body1),
    array('url' => 'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'PUT', 'body' => $body2),
    array('url' => 'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'PUT', 'body' => $body3),
    array('url' => 'https://api.prod.jibble.io/v1/TimeEntries/ClockIn', 'method' => 'PUT', 'body' => $body1),
);

foreach ($endpoints as $endpoint) {
    $ch = curl_init($endpoint['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $endpoint['method']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($endpoint['body']));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $api_key_secret,
        'Content-Type: application/json',
        'Accept: application/json'
    ));
    
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $tests[] = array(
        'url' => $endpoint['url'],
        'method' => $endpoint['method'],
        'code' => $code,
        'response' => substr($response, 0, 1000),
        'success' => ($code >= 200 && $code < 300)
    );
}

echo json_encode(array('tests' => $tests), JSON_PRETTY_PRINT);
?>