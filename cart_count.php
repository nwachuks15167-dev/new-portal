<?php

session_start();

header("Content-Type: application/json");
header("Cache-Control: no-store");

require_once __DIR__ . "/classes/Product.php";

$product = new Product();

$total = 0;

// Logged-in user
if (!empty($_SESSION['user_id'])) {

    $user_id = $_SESSION['user_id'];

    $total = $product->getCartQuantity($user_id);

} else {

    // Guest user
    if (isset($_SESSION['my_products'])) {

        foreach ($_SESSION['my_products'] as $id => $quantity) {

            $productData = $product->getProductById((int) $id);

            if ($productData && $productData['is_deleted'] == 0) {

                $total += (int) $quantity;
            }
        }
    }
}

echo json_encode([
    "success" => true,
    "total" => $total
]);