<?php
require_once "db.php";

function insert_product() {
    global $connection;

    $product_name = $_POST["product_name"];
    $price        = $_POST["price"];
    $quantity     = $_POST["quantity"];
    $seller       = $_POST["seller"];

    // query INSERT yang benar
    $query = "INSERT INTO products (product_name, price, quantity, seller)
              VALUES ('$product_name', '$price', '$quantity', '$seller')";

    if (mysqli_query($connection, $query)) {
        $response = array(
            'status' => 1,
            'status_message' => 'Produk berhasil ditambahkan.'
        );
    } else {
        $response = array(
            'status' => 0,
            'status_message' => 'Produk GAGAL ditambahkan.'
        );
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}

function get_products($product_id = 0) {
    global $connection;

    // query untuk ambil semua produk
    $query = "SELECT * FROM products";

    // jika ada product_id, ambil satu produk
    if ($product_id != 0) {
        $query .= " WHERE id = " . intval($product_id) . " LIMIT 1";
    }

    $response = array();
    $result = mysqli_query($connection, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = $row;
    }

    // respon untuk client dalam format JSON
    header('Content-Type: application/json');
    echo json_encode($response);
}


function update_product($product_id) {
    global $connection;

    $data = json_decode(file_get_contents("php://input"), true);

    $product_name = $data["product_name"];
    $price        = $data["price"];
    $quantity     = $data["quantity"];
    $seller       = $data["seller"];

    $query = "UPDATE products SET 
                product_name = '$product_name',
                price = '$price',
                quantity = '$quantity',
                seller = '$seller'
              WHERE id = $product_id";

    if (mysqli_query($connection, $query)) {
        $response = [
            'status' => 1,
            'status_message' => 'Produk berhasil diupdate.'
        ];
    } else {
        $response = [
            'status' => 0,
            'status_message' => 'Produk GAGAL diupdate.'
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}

function delete_product($product_id) {
    global $connection;

    $query = "DELETE FROM products WHERE id = " . intval($product_id);

    if (mysqli_query($connection, $query)) {
        $response = array(
            'status' => 1,
            'status_message' => 'Produk berhasil dihapus.'
        );
    } else {
        $response = array(
            'status' => 0,
            'status_message' => 'Produk GAGAL dihapus.'
        );
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}

?>
