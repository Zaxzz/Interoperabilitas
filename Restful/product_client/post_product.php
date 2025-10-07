<?php
$data = array(
    'product_name' => 'XYZ Television',
    'price' => 1000,
    'quantity' => 10,
    'seller' => 'Ganang Store'
);

$url = 'http://ganang:8080/products';

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_json = curl_exec($ch);
curl_close($ch);

$response = json_decode($response_json, true);

echo "<h2>Response dari API:</h2><pre>";
print_r($response);
echo "</pre>";
?>
