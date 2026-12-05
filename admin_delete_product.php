
<?php
session_start();

include 'config/database.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID!");
}

$id = (int) $_GET['id'];

// Check whether product exists
$check = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");

if (mysqli_num_rows($check) == 0) {
    die("Product Not Found!");
}

// Delete product
$query = "DELETE FROM products WHERE id = $id";

if (mysqli_query($conn, $query)) {
    header("Location: admin_manage_products.php?message=deleted");
    exit();
} else {
    echo "Error deleting product: " . mysqli_error($conn);
}
?>
