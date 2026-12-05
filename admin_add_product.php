
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_product'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category_id = $_POST['category_id'];

    $query = "INSERT INTO products
              (product_name, price, image, category_id)
              VALUES
              ('$product_name', '$price', '$image', '$category_id')";

    if (mysqli_query($conn, $query)) {
        $message = "Product Added Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h1>Add New Product</h1>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <label>Product Name:</label>
        <input type="text" name="product_name" required>
        <br><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" required>
        <br><br>

        <label>Image File Name:</label>
        <input type="text" name="image" placeholder="mobile.jpg" required>
        <br><br>

        <label>Category:</label>
        <select name="category_id" required>

            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>

                <option value="<?php echo $category['id']; ?>">
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>

            <?php } ?>

        </select>
        <br><br>

        <button type="submit" name="add_product">
            Add Product
        </button>

    </form>

    <br>

    <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
