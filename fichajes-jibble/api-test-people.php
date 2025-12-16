// Crea un nuevo archivo: api-test-people.php
<?php
header('Content-Type: application/json');

$client_id = 'd19d0057-4d8f-4b98-bc5d-07d62481d916';
$client_secret = '71DqFOp37NIY1uHWxzojd1SeN1eyac13FqTTSPLWWK6UxntX';

// Obtener token
$token_url = 'https://identity.prod.jibble.io/connect/token';
$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'grant_type' => 'client_credentials',
    'client_id' => $client_id,
    'client_secret' => $client_secret
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/x-www-form-urlencoded'
]);
$token = json_decode(curl_exec($ch), true)['access_token'];
curl_close($ch);

// Obtener lista de personas
$ch = curl_init('https://workspace.prod.jibble.io/v1/People');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
]);
$people = curl_exec($ch);
curl_close($ch);

echo $people;
?>