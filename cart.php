
<?php
session_start();

include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();

$total = 0;
?>

<!DOCTYPE html>
<html>

<head>
    <title>Shopping Cart - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>My Shopping Cart</h1>

    <a href="index.php">Continue Shopping</a>

    <?php if (empty($cart)) { ?>

        <h3>Your cart is empty!</h3>

    <?php } else { ?>

        <form action="update_cart.php" method="POST">

            <table border="1" cellpadding="10">

                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($cart as $product_id => $quantity) {

                    $product_id = (int) $product_id;

                    $query = "SELECT * FROM products WHERE id = $product_id";
                    $result = mysqli_query($conn, $query);

                    if ($product = mysqli_fetch_assoc($result)) {

                        $subtotal = $product['price'] * $quantity;
                        $total += $subtotal;
                ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($product['price']); ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                name="quantity[<?php echo $product_id; ?>]"
                                value="<?php echo $quantity; ?>"
                                min="0"
                            >
                        </td>

                        <td>
                            Rs. <?php echo number_format($subtotal); ?>
                        </td>

                        <td>
                            <a href="remove_from_cart.php?id=<?php echo $product_id; ?>">
                                Remove
                            </a>
                        </td>

                    </tr>

                <?php
                    }
                }
                ?>

            </table>

            <br>

            <button type="submit" name="update">
                Update Cart
            </button>

        </form>

        <h3>
            Total Amount: Rs. <?php echo number_format($total); ?>
        </h3>
<a href="checkout.php">Proceed to Checkout</a>
    <?php } ?>

</body>
</html>
