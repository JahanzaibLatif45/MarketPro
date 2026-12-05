
<?php
session_start();
include "config/database.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check order ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Order ID");
}

$order_id = (int) $_GET['id'];

// Fetch order and customer details
$order_sql = "SELECT orders.*,
              COALESCE(users.name, orders.full_name) AS customer_name,
              users.email,
              orders.order_status AS current_status
              FROM orders
              LEFT JOIN users ON orders.user_id = users.id
              WHERE orders.id = ?";

$stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);

$order_result = mysqli_stmt_get_result($stmt);

if (!$order_result) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($order_result) == 0) {
    die("Order not found.");
}

$order = mysqli_fetch_assoc($order_result);
mysqli_stmt_close($stmt);

// Fetch ordered products
$items_sql = "SELECT order_items.*, products.product_name
              FROM order_items
              JOIN products ON order_items.product_id = products.id
              WHERE order_items.order_id = ?";

$stmt = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);

$items_result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details - MarketPro</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        .details {
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #222;
            color: white;
        }

        .status {
            font-weight: bold;
            color: blue;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Order Details</h2>

    <div class="details">

        <h3>Customer Information</h3>

        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($order['customer_name'] ?? ''); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($order['email'] ?? 'Not Available'); ?>
        </p>

        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($order['phone'] ?? ''); ?>
        </p>

        <p><strong>Address:</strong>
            <?php echo htmlspecialchars($order['address'] ?? ''); ?>
        </p>

        <p><strong>City:</strong>
            <?php echo htmlspecialchars($order['city'] ?? ''); ?>
        </p>

        <hr>

        <h3>Order Information</h3>

        <p><strong>Order ID:</strong>
            <?php echo $order['id']; ?>
        </p>

        <p><strong>Order Date:</strong>
            <?php echo htmlspecialchars($order['order_date']); ?>
        </p>

        <p><strong>Payment Method:</strong>
            <?php echo htmlspecialchars($order['payment_method']); ?>
        </p>

        <p><strong>Order Status:</strong>
            <span class="status">
                <?php echo htmlspecialchars($order['current_status'] ?? 'Pending'); ?>
            </span>
        </p>

    </div>

    <h3>Ordered Products</h3>

    <table>

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $grand_total = 0;

        while ($item = mysqli_fetch_assoc($items_result)) {

            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;
        ?>

        <tr>
            <td><?php echo htmlspecialchars($item['product_name']); ?></td>

            <td>Rs. <?php echo number_format($item['price'], 2); ?></td>

            <td><?php echo $item['quantity']; ?></td>

            <td>Rs. <?php echo number_format($subtotal, 2); ?></td>
        </tr>

        <?php } ?>

        <tr>
            <th colspan="3">Total Amount</th>
            <th>Rs. <?php echo number_format($grand_total, 2); ?></th>
        </tr>

    </table>

    <br>

    <a href="admin_manage_orders.php">← Back to Manage Orders</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
