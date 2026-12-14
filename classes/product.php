<?php
require_once "database.php";

class product extends Database{
   
    public function __construct()
    {
        parent::__construct();
    }

   public function getallproduct()
    {
        $sql = "SELECT *
                FROM products
                WHERE is_deleted = 0
                ORDER BY id DESC";

        $result = mysqli_query($this->conn, $sql);

        if(!$result)
        {
            return false;
        }

        return $result;
    }

    public function addproduct($user_id, $product_name, $price, $description, $image, $quantity, $category)
    {
        $sql = "INSERT INTO products
        (user_id, product_name, price, description, image, quantity, category)
        VALUES
        ('$user_id', '$product_name', '$price', '$description', '$image', '$quantity', '$category')";
        return mysqli_query($this->conn, $sql);
    }

    public function getproductbyid($id)
    {
        $sql    = "SELECT * FROM products WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function getProductsByUser($user_id)
    {
        $sql = "SELECT
                products.*,
                user_products.product_id,
                user_products.quantity
            FROM user_products
            INNER JOIN products
            ON user_products.product_id = products.id
            WHERE user_products.user_id='$user_id'
            AND products.is_deleted = 0
            ORDER BY user_products.id DESC";

        return mysqli_query($this->conn,$sql);
    }

    public function updateproduct($id, $product_name, $price, $description, $image, $quantity, $category)
    {
        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    description = '$description',
                    image = '$image',
                    quantity = '$quantity',
                    category = '$category'

                    WHERE id='$id'";
                    return mysqli_query($this->conn, $sql);
    }

    public function countProducts()
    {
        $sql = "SELECT COUNT(*) AS total FROM products";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function countUserProducts($user_id)
    {
        $sql = "SELECT COUNT(*) AS total
            FROM user_products
            WHERE user_id = '$user_id'";
        $result = mysqli_query($this->conn, $sql);

        return mysqli_fetch_assoc($result);
    }

    public function getLatestProducts($limit = 5)
    {
        $sql = "SELECT *FROM products WHERE is_deleted = 0 ORDER BY created_at DESC LIMIT $limit";
        $result = mysqli_query($this->conn, $sql);
        return $result;
    }


    public function deleteProduct($product_id)
    {
        $product_id = (int) $product_id;

        $sql = "UPDATE products
                SET is_deleted = 1
                WHERE id = '$product_id'";

        return mysqli_query($this->conn, $sql);
    }


    public function deletemyproduct($user_id, $product_id)
    {
        $sql = "DELETE FROM user_products
                WHERE user_id = '$user_id'
                AND product_id = '$product_id'";

        return mysqli_query($this->conn, $sql);
    }

    public function increaseQuantity($user_id, $product_id)
    {
        // Get stock from products table
        $product = mysqli_query($this->conn,
            "SELECT quantity
             FROM products
             WHERE id='$product_id'");
        $productData = mysqli_fetch_assoc($product);

        if(!$productData)
        {
            return false;
        }
        $stock = $productData['quantity'];

        // Get current cart quantity
        $cart = mysqli_query($this->conn,
            "SELECT quantity
             FROM user_products
             WHERE user_id='$user_id'
             AND product_id='$product_id'");
        $cartData = mysqli_fetch_assoc($cart);
        if(!$cartData)
        {
            return false;
        }

        $cartQuantity = $cartData['quantity'];
        // Stop when cart quantity reaches available stock
        if($cartQuantity >= $stock)
        {
            return false;
        }

         // Increase by 1
        $update = "UPDATE user_products
               SET quantity = quantity + 1
               WHERE user_id='$user_id'
               AND product_id='$product_id'";

        return mysqli_query($this->conn, $update);
    }

    public function decreaseQuantity($user_id, $product_id)
    {
        $sql = "SELECT quantity
            FROM user_products
            WHERE user_id='$user_id'
            AND product_id='$product_id'";

        $result = mysqli_query($this->conn, $sql);

        if(!$result)
        {
            return false;
        }
        $user_product = mysqli_fetch_assoc($result);

        // Product was not found
        if(!$user_product)
        {
            return false;
        }

        // Only decrease if quantity is greater than 1
        if($user_product['quantity'] > 1)
        {
            $update = "UPDATE user_products
                   SET quantity = quantity - 1
                   WHERE user_id='$user_id'
                   AND product_id='$product_id'";

            return mysqli_query($this->conn, $update);
        }

        return false;
    }

    public function getProductsByCategory($category)
    {
        $category = mysqli_real_escape_string($this->conn, $category);

        $sql = "SELECT * FROM products
                WHERE is_deleted = 0
                AND category = '$category'
                ORDER BY id DESC";

        return mysqli_query($this->conn, $sql);
    }

    public function searchProducts($search)
    {
        $search = mysqli_real_escape_string($this->conn, $search);

        $sql = "SELECT *
            FROM products
            WHERE is_deleted = 0
            AND (product_name LIKE '%$search%'
            OR category LIKE '%$search%'
            OR description LIKE '%$search%')
            ORDER BY id DESC";

        return mysqli_query($this->conn, $sql);
    }

    
    public function mergeSessionCart($user_id, $session_cart)
    {
        $user_id = (int) $user_id;

        if ($user_id < 1) {
            return false;
        }

        if (empty($session_cart)) {
            return true;
        }

        // Start transaction
        $this->conn->begin_transaction();

        foreach ($session_cart as $product_id => $quantity) {

            $product_id = (int) $product_id;
            $quantity = (int) $quantity;

            if ($product_id < 1 || $quantity < 1) {
                $this->conn->rollback();
                return false;
            }

            // Check product and available stock
            $sql = "SELECT quantity
                    FROM products
                    WHERE id = $product_id
                    AND is_deleted = 0
                    FOR UPDATE";

            $result = mysqli_query($this->conn, $sql);

            if (!$result) {
                $this->conn->rollback();
                return false;
            }

            $product = mysqli_fetch_assoc($result);

            if (!$product) {
                $this->conn->rollback();
                return false;
            }

            $stock = (int) $product['quantity'];

            // Check existing user product
            $sql = "SELECT quantity
                    FROM user_products
                    WHERE user_id = $user_id
                    AND product_id = $product_id
                    FOR UPDATE";

            $result = mysqli_query($this->conn, $sql);

            if (!$result) {
                $this->conn->rollback();
                return false;
            }

            $existing = mysqli_fetch_assoc($result);

            $old_quantity = 0;

            if ($existing) {
                $old_quantity = (int) $existing['quantity'];
            }

            // Calculate new quantity
            $new_quantity = $old_quantity + $quantity;

            // Check available stock
            if ($new_quantity > $stock) {
                $this->conn->rollback();
                return false;
            }

            // Update existing product or insert a new one
            if ($existing) {

                $sql = "UPDATE user_products
                        SET quantity = $new_quantity
                        WHERE user_id = $user_id
                        AND product_id = $product_id";

            } else {

                $sql = "INSERT INTO user_products
                        (user_id, product_id, quantity)
                        VALUES ($user_id, $product_id, $quantity)";
            }

            $result = mysqli_query($this->conn, $sql);

            if (!$result) {
                $this->conn->rollback();
                return false;
            }
        }

        // Save all changes
        $this->conn->commit();

        return true;
    }

    public function addQuantityToMyProducts($user_id, $product_id, $quantity)
    {
        $user_id = (int) $user_id;
        $product_id = (int) $product_id;
        $quantity = (int) $quantity;

        if ($user_id < 1 || $product_id < 1 || $quantity < 1) {
            return false;
        }

        // Start transaction
        $this->conn->begin_transaction();

        // Get available product stock
        $sql = "SELECT quantity
                FROM products
                WHERE id = $product_id
                AND is_deleted = 0
                FOR UPDATE";

        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            $this->conn->rollback();
            return false;
        }

        $product = mysqli_fetch_assoc($result);

        if (!$product) {
            $this->conn->rollback();
            return false;
        }

        $stock = (int) $product['quantity'];

        // Check user's existing product quantity
        $sql = "SELECT quantity
                FROM user_products
                WHERE user_id = $user_id
                AND product_id = $product_id
                FOR UPDATE";

        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            $this->conn->rollback();
            return false;
        }

        $existing = mysqli_fetch_assoc($result);

        $current = 0;

        if ($existing) {
            $current = (int) $existing['quantity'];
        }

        // Calculate new quantity
        $newQuantity = $current + $quantity;

        // Check available stock
        if ($newQuantity > $stock) {
            $this->conn->rollback();
            return false;
        }

        // Update existing product or insert a new one
        if ($existing) {

            $sql = "UPDATE user_products
                    SET quantity = $newQuantity
                    WHERE user_id = $user_id
                    AND product_id = $product_id";

        } else {

            $sql = "INSERT INTO user_products
                    (user_id, product_id, quantity)
                    VALUES ($user_id, $product_id, $quantity)";
        }

        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            $this->conn->rollback();
            return false;
        }

        // Save all changes
        $this->conn->commit();

        return true;
    }

    public function getCartQuantity($user_id)
    {
        $user_id = (int) $user_id;

        $sql = "SELECT COALESCE(SUM(user_products.quantity), 0) AS total
                FROM user_products
                INNER JOIN products
                ON user_products.product_id = products.id
                WHERE user_products.user_id = $user_id
                AND products.is_deleted = 0";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        return (int) $row['total'];
    }
}