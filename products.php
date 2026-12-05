
<?php
session_start();

include 'config/database.php';

// Search value
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Category filter
$category_id = "";
if (isset($_GET['category'])) {
    $category_id = $_GET['category'];
}

// Price sorting
$sort = "";
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
}

// Build product query
$query = "SELECT products.*, categories.category_name
          FROM products
          LEFT JOIN categories
          ON products.category_id = categories.id
          WHERE products.product_name LIKE '%" .
          mysqli_real_escape_string($conn, $search) . "%'";

// Apply category filter
if ($category_id != "" && is_numeric($category_id)) {
    $category_id = (int) $category_id;
    $query .= " AND products.category_id = $category_id";
}

// Apply price sorting
if ($sort == "low") {
    $query .= " ORDER BY products.price ASC";
} elseif ($sort == "high") {
    $query .= " ORDER BY products.price DESC";
} else {
    $query .= " ORDER BY products.id DESC";
}

$result = mysqli_query($conn, $query);

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active'");
?>

<!DOCTYPE html>
<html>

<head>
    <title>All Products - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>Market<span>Pro</span></h1>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </header>

    <div class="container">

        <h2>All Products</h2>

        <!-- Search and Filter Form -->
        <form method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search product..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <select name="category">

                <option value="">All Categories</option>

                <?php while ($category = mysqli_fetch_assoc($categories)) { ?>

                    <option
                        value="<?php echo $category['id']; ?>"
                        <?php if ($category_id == $category['id']) echo "selected"; ?>
                    >
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>

                <?php } ?>

            </select>

            <select name="sort">

                <option value="">Default Sorting</option>

                <option value="low" <?php if ($sort == "low") echo "selected"; ?>>
                    Price: Low to High
                </option>

                <option value="high" <?php if ($sort == "high") echo "selected"; ?>>
                    Price: High to Low
                </option>

            </select>

            <button type="submit">Apply</button>

            <a href="products.php">Reset</a>

        </form>

        <br>

        <div class="products">

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                    <div class="product">

         <img
    src="assets/images/<?php echo htmlspecialchars($product['image']); ?>?v=2"
    alt="<?php echo htmlspecialchars($product['product_name']); ?>"
    style="width:200px; height:180px; object-fit:contain; display:block; margin:auto;"
>
                        <h3>
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </h3>

                        <p>
                            Price: Rs.
                            <?php echo number_format($product['price']); ?>
                        </p>

                        <p>
                            Category:
                            <?php echo htmlspecialchars($product['category_name'] ?? 'No Category'); ?>
                        </p>

                        <a href="product_details.php?id=<?php echo $product['id']; ?>">
                            View Details
                        </a>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No products found!</p>

            <?php } ?>

        </div>

    </div>

</body>
</html>
