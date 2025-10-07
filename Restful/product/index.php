<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once "db.php";
require_once "functions.php";

$request_method = $_SERVER["REQUEST_METHOD"];

switch ($request_method) {
    case 'GET':
    if (!empty($_GET["product_id"])) {
        $product_id = intval($_GET["product_id"]);
        get_products($product_id);
    } else {
        get_products();
    }
    break;

    case 'POST':
         insert_product();
        break;

    case 'PUT':
         $product_id = intval($_GET["product_id"]);
    update_product($product_id);

        break;

    case 'DELETE':
         $product_id = intval($_GET["product_id"]);
    delete_product($product_id);
        break;

    default:
        http_response_code(405);
        echo json_encode(['message' => 'Method Not Allowed']);
        break;
}
?>
