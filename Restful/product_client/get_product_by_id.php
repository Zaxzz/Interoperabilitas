<?php
$url = 'http://ganang:8080/products/3';

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_HTTPGET, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_json = curl_exec($ch);

curl_close($ch);

$response = json_decode($response_json, true);

echo "<h2>Data Produk dengan ID 3:</h2><pre>";
print_r($response);
echo "</pre>";
?>
