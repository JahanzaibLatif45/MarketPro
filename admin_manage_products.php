
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get all products
$query = "SELECT products.*, categories.category_name
          FROM products
          LEFT JOIN categories
          ON products.category_id = categories.id
          ORDER BY products.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Products - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Manage Products</h1>

    <p>Here you can manage all your products.</p>

    <a href="admin_add_product.php">Add New Product</a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php while ($product = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo $product['id']; ?></td>

                <td>
                    <img
                       <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>?v=2">
                        width="60"
                        alt="Product Image"
                    >
                </td>

                <td>
                    <?php echo htmlspecialchars($product['product_name']); ?>
                </td>

                <td>
                    Rs. <?php echo number_format($product['price']); ?>
                </td>

                <td>
                    <?php
$stock = $product['stock_quantity'];

if ($stock == 0) {
    echo "Out of Stock";
} elseif ($stock <= 5) {
    echo "Low Stock ($stock)";
} else {
    echo $stock;
}
?>
                </td>

                <td>
                    <?php echo htmlspecialchars($product['category_name'] ?? 'No Category'); ?>
                </td>

                <td>
                    <a href="admin_edit_product.php?id=<?php echo $product['id']; ?>">
                        Edit
                    </a>

                    |

                    <a
                        href="admin_delete_product.php?id=<?php echo $product['id']; ?>"
                        onclick="return confirm('Are you sure you want to delete this product?');"
                    >
                        Delete
                    </a>
                </td>

            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
