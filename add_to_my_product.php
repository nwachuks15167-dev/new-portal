
<?php

session_start();

require_once __DIR__ . "/classes/Product.php";

header("Content-Type: application/json");

$product = new Product();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] != "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed"
    ]);

    exit;
}

// Receive product information
$product_id = filter_input(
    INPUT_POST, "product_id", FILTER_VALIDATE_INT
);

$quantity = filter_input(
    INPUT_POST, "quantity", FILTER_VALIDATE_INT
);

// Validate product ID and quantity
if (!$product_id || $product_id < 1 ||
    !$quantity || $quantity < 1) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid product or quantity"
    ]);

    exit;
}

// Retrieve product information
$productData = $product->getProductById($product_id);

// Check if product exists or has been deleted
if (!$productData || $productData['is_deleted'] == 1) {

    echo json_encode([
        "success" => false,
        "message" => "Product is no longer available"
    ]);

    exit;
}

// Available stock
$stock = (int) $productData['quantity'];

if ($quantity > $stock) {

    echo json_encode([
        "success" => false,
        "message" => "Selected quantity exceeds available stock"
    ]);

    exit;
}

// Check if user is logged in
if (!empty($_SESSION['user_id'])) {

    $user_id = $_SESSION['user_id'];

    // Add product to the user's database cart
    $result = $product->addQuantityToMyProducts(
        $user_id,
        $product_id,
        $quantity
    );

    if (!$result) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to add product. Check available stock"
        ]);

        exit;
    }

    // Get updated cart quantity
    $total = $product->getCartQuantity($user_id);

} else {

    // Create session cart for guest users
    if (!isset($_SESSION['my_products'])) {

        $_SESSION['my_products'] = [];
    }

    // Get existing quantity
    $currentQuantity =
        $_SESSION['my_products'][$product_id] ?? 0;

    // Calculate new quantity
    $newQuantity = $currentQuantity + $quantity;

    // Check available stock
    if ($newQuantity > $stock) {

        echo json_encode([
            "success" => false,
            "message" => "Total quantity exceeds available stock"
        ]);

        exit;
    }

    // Save product in guest session
    $_SESSION['my_products'][$product_id] = $newQuantity;

    // Count available products in guest cart
    $total = 0;

    foreach ($_SESSION['my_products'] as $id => $qty) {

        $item = $product->getProductById((int) $id);

        if ($item && $item['is_deleted'] == 0) {

            $total += (int) $qty;
        }
    }
}

// Return successful response
echo json_encode([
    "success" => true,
    "message" => "Product added successfully",
    "total" => $total
]);

exit;
