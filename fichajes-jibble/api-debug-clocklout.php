<?php
header('Content-Type: application/json');

$api_key_id = '9279dc8a-905a-4dce-8b47-58f5034f4766';
$api_key_secret = 'p-qRAcdGcM3gothBA7SG9o1vSwWiKYS59MjL99mFeJhYwyqP';
$personId = '6b2a02c2-8942-43fe-839e-eace7c228802';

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

$result = array();

// 2. Buscar TODOS los TimeEntries de esta persona
$get_all_url = 'https://time-tracking.prod.jibble.io/v1/TimeEntries?$filter=personId eq \'' . $personId . '\'&$orderby=time desc&$top=5';

$ch = curl_init($get_all_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $access_token,
    'Accept: application/json'
));

$all_response = curl_exec($ch);
$all_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result['step1_all_entries'] = array(
    'code' => $all_code,
    'data' => json_decode($all_response, true)
);

// 3. Buscar solo los ACTIVOS
$filter_active = "personId eq '" . $personId . "' and status eq 'Active'";
$get_active_url = 'https://time-tracking.prod.jibble.io/v1/TimeEntries?$filter=' . urlencode($filter_active) . '&$orderby=time desc';

$ch = curl_init($get_active_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $access_token,
    'Accept: application/json'
));

$active_response = curl_exec($ch);
$active_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result['step2_active_entries'] = array(
    'code' => $active_code,
    'data' => json_decode($active_response, true)
);

// 4. Intentar crear un TimeEntry de salida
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

$clockout_response = curl_exec($ch);
$clockout_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result['step3_clockout_attempt'] = array(
    'code' => $clockout_code,
    'response' => json_decode($clockout_response, true),
    'body_sent' => $body
);

echo json_encode($result, JSON_PRETTY_PRINT);
?>