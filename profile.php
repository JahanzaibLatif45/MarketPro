
<?php
session_start();

include 'config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Get customer information
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get customer orders
$order_query = "SELECT * FROM orders
                WHERE user_id = $user_id
                ORDER BY order_date DESC";

$order_result = mysqli_query($conn, $order_query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Profile - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>My Customer Profile</h1>

    <a href="index.php">Home</a>

    <?php if ($user) { ?>

        <h2>Personal Information</h2>

        <p>
            Name:
            <?php echo htmlspecialchars($user['name']); ?>
        </p>

        <p>
            Email:
            <?php echo htmlspecialchars($user['email']); ?>
        </p>

    <?php } ?>

    <hr>

    <h2>My Order History</h2>

    <?php if (mysqli_num_rows($order_result) > 0) { ?>

        <table border="1" cellpadding="10">

            <tr>
                <th>Order ID</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
            </tr>

            <?php while ($order = mysqli_fetch_assoc($order_result)) { ?>

                <tr>

                    <td>
                        <?php echo $order['id']; ?>
                    </td>

                    <td>
                        <?php echo $order['order_date']; ?>
                    </td>

                    <td>
                        Rs. <?php echo number_format($order['total_amount']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($order['payment_method']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($order['order_status']); ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <p>You have not placed any orders yet.</p>

    <?php } ?>

</body>
</html>
