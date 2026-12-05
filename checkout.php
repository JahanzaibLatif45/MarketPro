
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Checkout - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Checkout</h1>

    <form action="place_order.php" method="POST">

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone" required>

        <br><br>

        <label>Complete Address:</label>
        <textarea name="address" required></textarea>

        <br><br>

        <label>City:</label>
        <input type="text" name="city" required>

        <br><br>

        <button type="submit">Place Order</button>

    </form>

</body>
</html>
