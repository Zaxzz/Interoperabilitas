<?php
$data = array(
    'product_name' => 'Laptop Gaming',
    'price' => 15000,
    'quantity' => 15,
    'seller' => 'ABC Trading Inc.'
);

$url = 'http://ganang:8080/products/3';

$jsonData = json_encode($data);

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");

curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
));

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_json = curl_exec($ch);

curl_close($ch);

$response = json_decode($response_json, true);

echo "<h2>Response dari API:</h2><pre>";
print_r($response);
echo "</pre>";
?>
