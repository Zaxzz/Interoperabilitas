<?php
$url = 'http://ganang:8080/products';

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_HTTPGET, true);           
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    
$response_json = curl_exec($ch);

curl_close($ch);

$response = json_decode($response_json, true);

echo "<h2>Data Produk dari API:</h2><pre>";
print_r($response);
echo "</pre>";
?>
