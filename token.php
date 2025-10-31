<?php
// token.php
// Return JSON with access_token

$consumerKey = 'XNNoDDNf8GOpjw5PcrvJnXN41SjaNjApqbxYVXP6hr86dGAI';
$consumerSecret = 'nsjrecbrGUDrYhRqmaGH3vBMRLHOINqQEz8yXqa8a9H9GT5hTVvzDJp69hb57f0q';

$credentials = base64_encode($consumerKey . ':' . $consumerSecret);
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
// for production use https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $result;
