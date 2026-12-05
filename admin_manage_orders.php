
<?php
session_start();
include "config/database.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Allowed order statuses
$allowed_statuses = [
    "Pending",
    "Processing",
    "Shipped",
    "Delivered",
    "Cancelled"
];

// Update order status
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please try again.");
    }

    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['order_status'];

    if ($order_id > 0 && in_array($new_status, $allowed_statuses, true)) {

        $update_sql = "UPDATE orders SET order_status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);

        mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header("Location: admin_manage_orders.php?updated=1");
            exit();
        } else {
            die("Update Error: " . mysqli_error($conn));
        }
    } else {
        die("Invalid order information.");
    }
}

// Fetch all orders
$sql = "SELECT orders.*,
        COALESCE(users.name, orders.full_name) AS customer_name,
        users.email
        FROM orders
        LEFT JOIN users ON orders.user_id = users.id
        ORDER BY orders.order_date DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders - MarketPro</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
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

        a {
            text-decoration: none;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
        }

        select {
            padding: 7px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 7px 10px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #146c43;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<h2>Manage Customer Orders</h2>

<a class="back" href="admin_dashboard.php">
    ← Back to Dashboard
</a>

<?php if (isset($_GET['updated'])) { ?>
    <div class="success">
        Order status updated successfully!
    </div>
<?php } ?>

<table>

    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Total Amount</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Order Date</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {

        while ($order = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td>
            <?php echo $order['id']; ?>
        </td>

        <td>
            <?php echo htmlspecialchars($order['customer_name'] ?? ''); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($order['email'] ?? ''); ?>
        </td>

        <td>
            Rs. <?php echo number_format($order['total_amount'], 2); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($order['payment_method'] ?? ''); ?>
        </td>

        <td>

            <form method="POST" action="admin_manage_orders.php">

                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <input type="hidden" name="order_id"
                       value="<?php echo $order['id']; ?>">

                <select name="order_status" required>

                    <?php foreach ($allowed_statuses as $status) { ?>

                        <option value="<?php echo $status; ?>"
                            <?php
                            if ($order['order_status'] == $status) {
                                echo "selected";
                            }
                            ?>>
                            <?php echo $status; ?>
                        </option>

                    <?php } ?>

                </select>

                <br><br>

                <button type="submit">
                    Update Status
                </button>

            </form>

        </td>

        <td>
            <?php echo htmlspecialchars($order['order_date'] ?? ''); ?>
        </td>

        <td>
            <a href="admin_order_details.php?id=<?php echo $order['id']; ?>">
                View Details
            </a>
        </td>

    </tr>

    <?php
        }

    } else {

        echo "<tr><td colspan='8'>No orders found.</td></tr>";

    }
    ?>

</table>

</body>
</html>
