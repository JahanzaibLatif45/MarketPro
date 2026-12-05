
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Category ID is missing.");
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id");
$category = mysqli_fetch_assoc($result);

if (!$category) {
    die("Category not found.");
}

$message = "";

if (isset($_POST['update_category'])) {

    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {

        $name = mysqli_real_escape_string($conn, $category_name);

        $sql = "UPDATE categories
                SET category_name = '$name'
                WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            header("Location: admin_manage_categories.php");
            exit();
        } else {
            $message = "Error updating category.";
        }

    } else {
        $message = "Category name is required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

<h2>Edit Category</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Category Name:</label>

    <input
        type="text"
        name="category_name"
        value="<?php echo htmlspecialchars($category['category_name']); ?>"
        required
    >

    <button type="submit" name="update_category">
        Update Category
    </button>

</form>

<br>

<a href="admin_manage_categories.php">Back to Categories</a>

</body>
</html>
