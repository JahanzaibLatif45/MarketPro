
<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

// Add Category
if (isset($_POST['add_category'])) {

    $category_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['category_name'])
    );

    if ($category_name != "") {
        $sql = "INSERT INTO categories (category_name)
                VALUES ('$category_name')";

        if (mysqli_query($conn, $sql)) {
            header("Location: admin_manage_categories.php");
            exit();
        } else {
            $message = "Error adding category.";
        }
    } else {
        $message = "Please enter category name.";
    }
}

// Activate / Deactivate Category
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action == "deactivate") {
        mysqli_query($conn,
            "UPDATE categories SET status='Inactive' WHERE id=$id"
        );
    }

    if ($action == "activate") {
        mysqli_query($conn,
            "UPDATE categories SET status='Active' WHERE id=$id"
        );
    }

    header("Location: admin_manage_categories.php");
    exit();
}

// Fetch Categories
$result = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories - MarketPro</title>
</head>
<body>

<h2>Admin - Manage Categories</h2>

<a href="admin_dashboard.php">Back to Dashboard</a>

<hr>

<h3>Add New Category</h3>

<p><?php echo $message; ?></p>

<form method="POST">

    <input
        type="text"
        name="category_name"
        placeholder="Enter Category Name"
        required
    >

    <button type="submit" name="add_category">
        Add Category
    </button>

</form>

<hr>

<h3>All Categories</h3>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>

        <td><?php echo $row['id']; ?></td>

        <td>
            <?php echo htmlspecialchars($row['category_name']); ?>
        </td>

        <td><?php echo $row['status']; ?></td>

        <td>

            <a href="admin_edit_category.php?id=<?php echo $row['id']; ?>">
                Edit
            </a>

            |

            <?php if ($row['status'] == "Active") { ?>

                <a href="admin_manage_categories.php?action=deactivate&id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Deactivate this category?')">
                    Deactivate
                </a>

            <?php } else { ?>

                <a href="admin_manage_categories.php?action=activate&id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Activate this category?')">
                    Activate
                </a>

            <?php } ?>

        </td>

    </tr>

    <?php } ?>

</table>

</body>
</html>
