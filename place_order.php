
<?php
session_start();

include 'config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check cart
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = (int) $_SESSION['user_id'];

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);

    $cart = $_SESSION['cart'];
    $total = 0;
    $products = [];

    mysqli_begin_transaction($conn);

    try {

        // Check products and available stock
        foreach ($cart as $product_id => $quantity) {

            $product_id = (int) $product_id;
            $quantity = (int) $quantity;

            if ($quantity <= 0) {
                throw new Exception("Invalid product quantity.");
            }

            $query = "SELECT id, price, stock
                      FROM products
                      WHERE id = $product_id
                      FOR UPDATE";

            $result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

$product = mysqli_fetch_assoc($result);
            if (!$product) {
                throw new Exception("Product not found.");
            }

            if ($product['stock'] < $quantity) {
                throw new Exception(
                    "Insufficient stock for product ID: " . $product_id
                );
            }

            $total += $product['price'] * $quantity;

            $products[] = [
                'id' => $product_id,
                'quantity' => $quantity,
                'price' => $product['price']
            ];
        }

        // Insert order
        $order_query = "INSERT INTO orders
        (user_id, full_name, phone, address, city, total_amount)
        VALUES
        ('$user_id', '$full_name', '$phone', '$address', '$city', '$total')";

        mysqli_query($conn, $order_query);

        $order_id = mysqli_insert_id($conn);

        // Insert order items and decrease stock
        foreach ($products as $product) {

            $product_id = $product['id'];
            $quantity = $product['quantity'];
            $price = $product['price'];

            // Save order item
            $item_query = "INSERT INTO order_items
            (order_id, product_id, quantity, price)
            VALUES
            ('$order_id', '$product_id', '$quantity', '$price')";

            mysqli_query($conn, $item_query);

            // Decrease product stock
            $stock_query = "UPDATE products
                            SET stock = stock - $quantity
                            WHERE id = $product_id
                            AND stock >= $quantity";

            mysqli_query($conn, $stock_query);

            if (mysqli_affected_rows($conn) != 1) {
                throw new Exception("Stock update failed.");
            }
        }

        // Save everything
        mysqli_commit($conn);

        // Empty cart
        unset($_SESSION['cart']);

        echo "<h2>Order Placed Successfully!</h2>";
        echo "<p>Your Order ID is: " . $order_id . "</p>";
        echo "<p>Payment Method: Cash on Delivery</p>";
        echo '<a href="index.php">Continue Shopping</a>';

    } catch (Exception $e) {

        mysqli_rollback($conn);

        echo "<h2>Order Failed!</h2>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo '<a href="cart.php">Back to Cart</a>';

    }

} else {

    header("Location: checkout.php");
    exit();

}
?>
