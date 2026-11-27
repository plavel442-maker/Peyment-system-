<?php
// SAHID Domain - Gram UPI Gateway checkout
// Usage: https://YOUR-SITE.com/buy.php?plan=1m   (1m, 2m, 4m, 1y)
// Your API key is kept here on the server, so customers never see it.

$API_KEY = 'FAM_bd97de50368059e1228f6ce7ec97a2fcdb7efbf51800659c';   // Demo key - replace with a new key after testing

// Prices are set here on the server, so nobody can change the amount from the browser.
$plans = [
    '1m' => ['name' => '1 Month',  'amount' => 80],
    '2m' => ['name' => '2 Months', 'amount' => 150],
    '4m' => ['name' => '4 Months', 'amount' => 300],
    '1y' => ['name' => '1 Year',   'amount' => 700],
];

$plan = $_GET['plan'] ?? '';
if (!isset($plans[$plan])) {
    http_response_code(400);
    exit('Please choose a valid plan.');
}

$url = 'https://gateway.anujbots.in/autoqr.php?' . http_build_query([
    'api_key' => $API_KEY,
    'amount'  => $plans[$plan]['amount'],
    'note'    => 'SAHID Domain - ' . $plans[$plan]['name'],
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response ?: '', true);

if (!empty($data['payment_url'])) {
    // Optional: save $data['order_id'] here so you can match the payment later.
    header('Location: ' . $data['payment_url']);
    exit;
}

http_response_code(502);
echo 'Payment page could not be opened right now. Please try again in a minute.';
