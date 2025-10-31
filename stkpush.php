<?php
// stkpush.php
// POST fields: fullname, phone (2547...,07...,01..), amount, account

$consumerKey = 'XNNoDDNf8GOpjw5PcrvJnXN41SjaNjApqbxYVXP6hr86dGAI';
$consumerSecret = 'nsjrecbrGUDrYhRqmaGH3vBMRLHOINqQEz8yXqa8a9H9GT5hTVvzDJp69hb57f0q';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'; // from Safaricom for your shortcode
$shortcode = '174379';
$callbackUrl = 'https://7b8fc930b623.ngrok-free.app/callback.php'; // must be accessible publicly (https)

function getAccessToken($consumerKey, $consumerSecret) {
    $credentials = base64_encode($consumerKey . ':' . $consumerSecret);
    $url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $result = curl_exec($ch);
    $json = json_decode($result, true);
    return $json['access_token'] ?? null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit('Method not allowed');
}
$fullname = trim($_POST['fullname']);
$phone = trim($_POST['phone']); // ensure format 2547XXXXXXXX
$amount = trim($_POST['amount']);
$accountRef = trim($_POST['account']) ?: '1288972032';

$token = getAccessToken($consumerKey, $consumerSecret);
if (!$token) { die('Could not get access token'); }

$timestamp = date('YmdHis'); // e.g. 20231005123045
$password = base64_encode($shortcode . $passkey . $timestamp);

$stkData = [
  "BusinessShortCode" => $shortcode,
  "Password" => $password,
  "Timestamp" => $timestamp,
  "TransactionType" => "CustomerPayBillOnline",
  "Amount" => (int)$amount,
  "PartyA" => $phone,
  "PartyB" => $shortcode,
  "PhoneNumber" => $phone,
  "CallBackURL" => $callbackUrl,
  "AccountReference" => $accountRef,
  "TransactionDesc" => "Payment from $fullname"
];

$curl = curl_init('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
// production use https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkData));
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($curl);
curl_close($curl);

header('Content-Type: application/json');
echo $response;
