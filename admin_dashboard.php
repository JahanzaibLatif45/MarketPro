
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Count total products
$product_query = "SELECT COUNT(*) AS total FROM products";
$product_result = mysqli_query($conn, $product_query);
$product_data = mysqli_fetch_assoc($product_result);

// Count total orders
$order_query = "SELECT COUNT(*) AS total FROM orders";
$order_result = mysqli_query($conn, $order_query);
$order_data = mysqli_fetch_assoc($order_result);

// Count total customers
$customer_query = "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'";
$customer_result = mysqli_query($conn, $customer_query);
$customer_data = mysqli_fetch_assoc($customer_result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>MarketPro Admin Dashboard</h1>

    <h3>
        Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
    </h3>

    <hr>

    <h2>Dashboard Overview</h2>

    <div class="container">

        <div class="product">
            <h3>Total Products</h3>
            <h2><?php echo $product_data['total']; ?></h2>
        </div>

        <div class="product">
            <h3>Total Orders</h3>
            <h2><?php echo $order_data['total']; ?></h2>
        </div>

        <div class="product">
            <h3>Total Customers</h3>
            <h2><?php echo $customer_data['total']; ?></h2>
        </div>

    </div>

    <hr>

    <h2>Manage Website</h2>

    <p><a href="index.php">View Website</a></p>

    <p><a href="products.php">View Products</a></p>

    <p><a href="admin_manage_products.php">Manage Products</a></p>

    <p><a href="admin_manage_categories.php">Manage Categories</a></p>

    <p><a href="profile.php">Customer Profile</a></p>

    <p><a href="admin_manage_orders.php">Manage Orders</a></p>

    <p><a href="admin_logout.php">Admin Logout</a></p>

</body>
</html>
