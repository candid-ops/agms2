<?php
require 'vendor/autoload.php';

$key = 'yWDH1MNG21Ys5JUfHAH2PhbQmLhSAGxYAdZLLJFBFsc5mLGic';
$secret = 'WFrr178KCuJbXsmakXjuUi67JltbULrOUKqGspZyZBZsBPzMmMCH3ZjP8Q2EWrkD';

$ch = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, $key . ':' . $secret);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: " . $status . "\n";
echo "Body: " . $response . "\n";