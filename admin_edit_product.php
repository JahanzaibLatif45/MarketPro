
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID!");
}

$id = (int) $_GET['id'];

$message = "";

// Get existing product
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    die("Product Not Found!");
}

$product = mysqli_fetch_assoc($result);

// Update product
if (isset($_POST['update_product'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category_id = (int) $_POST['category_id'];

    if (!is_numeric($price) || $price < 0) {
        $message = "Please enter a valid price!";
    } else {

        $update = "UPDATE products SET
                   product_name = '$product_name',
                   price = '$price',
                   image = '$image',
                   category_id = $category_id
                   WHERE id = $id";

        if (mysqli_query($conn, $update)) {
            $message = "Product Updated Successfully!";

            // Refresh product data
            $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
            $product = mysqli_fetch_assoc($result);

        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Product - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Edit Product</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Product Name:</label>
        <input
            type="text"
            name="product_name"
            value="<?php echo htmlspecialchars($product['product_name']); ?>"
            required
        >

        <br><br>

        <label>Price:</label>
        <input
            type="number"
            name="price"
            step="0.01"
            value="<?php echo htmlspecialchars($product['price']); ?>"
            required
        >

        <br><br>

        <label>Image File Name:</label>
        <input
            type="text"
            name="image"
            value="<?php echo htmlspecialchars($product['image']); ?>"
            required
        >

        <br><br>

        <label>Category:</label>

        <select name="category_id" required>

            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?php echo $category['id']; ?>"
                    <?php if ($category['id'] == $product['category_id']) echo "selected"; ?>
                >
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <button type="submit" name="update_product">
            Update Product
        </button>

    </form>

    <br>

    <a href="admin_manage_products.php">Back to Manage Products</a>

</body>
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID!");
}

$id = (int) $_GET['id'];

$message = "";

// Get existing product
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    die("Product Not Found!");
}

$product = mysqli_fetch_assoc($result);

// Update product
if (isset($_POST['update_product'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category_id = (int) $_POST['category_id'];
    $stock_quantity = (int) $_POST['stock_quantity'];

    if (!is_numeric($price) || $price < 0) {
        $message = "Please enter a valid price!";
    } elseif ($stock_quantity < 0) {
        $message = "Stock cannot be negative!";
    } else {

        $update = "UPDATE products SET
                   product_name = '$product_name',
                   price = '$price',
                   image = '$image',
                   category_id = $category_id,
                   stock_quantity = $stock_quantity
                   WHERE id = $id";

        if (mysqli_query($conn, $update)) {
            $message = "Product Updated Successfully!";

            // Refresh product data
            $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
            $product = mysqli_fetch_assoc($result);

        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Product - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Edit Product</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Product Name:</label>
        <input
            type="text"
            name="product_name"
            value="<?php echo htmlspecialchars($product['product_name']); ?>"
            required
        >

        <br><br>

        <label>Price:</label>
        <input
            type="number"
            name="price"
            step="0.01"
            value="<?php echo htmlspecialchars($product['price']); ?>"
            required
        >

        <br><br>

        <label>Image File Name:</label>
        <input
            type="text"
            name="image"
            value="<?php echo htmlspecialchars($product['image']); ?>"
            required
        >

        <br><br>

        <label>Category:</label>

        <select name="category_id" required>

            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?php echo $category['id']; ?>"
                    <?php if ($category['id'] == $product['category_id']) echo "selected"; ?>
                >
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <label>Stock Quantity:</label>
        <input
            type="number"
            name="stock_quantity"
            min="0"
            value="<?php echo $product['stock_quantity']; ?>"
            required
        >

        <br><br>

        <button type="submit" name="update_product">
            Update Product
        </button>

    </form>

    <br>

    <a href="admin_manage_products.php">Back to Manage Products</a>

</body>
</html>

</html>
