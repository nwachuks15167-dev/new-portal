<?php
session_start();

require_once __DIR__ . "/classes/Product.php";

$product = new Product();

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search != '') {
    $products = $product->searchProducts($search);
}
elseif ($category != '') {
    $products = $product->getProductsByCategory($category);
}
else {
    $products = $product->getallproduct();
};


?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>

     <link rel="stylesheet" href="includes/sidebar.css">

    <link rel="stylesheet" href="includes/product.css">

</head>

<body>
    <?php include "includes/cart_icon.php"; ?>
    <?php include "includes/sidebar.php"; ?>
    
<div class="main-content" id="mainContent">

    <h2 style="text-align:center;">All Products</h2>

        <form action="products.php" method="GET" class="search-form">
            <input 
                type="text"
                name="search"
                placeholder="Search for a product..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
            >

            <button type="submit">
                Search
            </button>

        </form>

      <div class="products-list">

    <?php while ($row = mysqli_fetch_assoc($products)) { ?>

<div class="product-card">

    <div class="product-image-container">

        <a href="product_details.php?id=<?php echo $row['id']; ?>">

            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
             alt="Product Image">

        </a>

        <form action="/newportal/add_to_my_product.php"
              method="POST"
              class="add-product-form quick-add-form">

            <input type="hidden"
                   name="product_id"
                   value="<?php echo $row['id']; ?>">

            <input type="hidden"
                   name="quantity"
                   value="1">

            <button type="submit"
                    class="quick-add-btn"
                    aria-label="Add Product">

                +

            </button>

        </form>

    </div>

    <h3>
        <?php echo htmlspecialchars($row['product_name']); ?>
    </h3>

    <p>
        ₦<?php echo number_format($row['price'], 2); ?>
    </p>

    <p>
        <?php echo htmlspecialchars($row['category']); ?>
    </p>

    <a href="product_details.php?id=<?php echo $row['id']; ?>"
       class="view-btn">

        View Details

    </a>

</div>

    <?php } ?>

</div>

</div>

<script src="includes/sidebar.js"></script>

</body>
</html>