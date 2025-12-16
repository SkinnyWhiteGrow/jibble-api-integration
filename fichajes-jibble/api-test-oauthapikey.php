<?php
header('Content-Type: application/json');

$api_key_id = '9279dc8a-905a-4dce-8b47-58f5034f4766';
$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';

// Intentar obtener token OAuth usando el API Key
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

$result = array(
    'step1_oauth' => array(
        'code' => $token_code,
        'response' => $token_response,
        'success' => ($token_code == 200)
    )
);

if ($token_code == 200) {
    $token_json = json_decode($token_response, true);
    $access_token = $token_json['access_token'];
    
    // Si obtuvimos el token, probar Clock In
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
    
    // Probar varios endpoints con el token OAuth
    $endpoints_to_test = array(
        'https://time-tracking.prod.jibble.io/v1/TimeEntries',
        'https://time-tracking.prod.jibble.io/v1/TimeEntries/ClockIn',
        'https://workspace.prod.jibble.io/v1/TimeEntries',
        'https://workspace.prod.jibble.io/v1/ClockIn'
    );
    
    $result['step2_clockin_tests'] = array();
    
    foreach ($endpoints_to_test as $url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $access_token,
            'Content-Type: application/json',
            'Accept: application/json'
        ));
        
        $response = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $result['step2_clockin_tests'][] = array(
            'url' => $url,
            'code' => $code,
            'response' => substr($response, 0, 1000),
            'success' => ($code >= 200 && $code < 300)
        );
    }
}

echo json_encode($result, JSON_PRETTY_PRINT);
?>