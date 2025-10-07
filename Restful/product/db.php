<?php
$connection = mysqli_connect('localhost', 'root', '', 'rest_api');

if (!$connection) {
    die(json_encode(['message' => 'Koneksi database gagal: ' . mysqli_connect_error()]));
}
?>
