
<?php
session_start();

include 'config/database.php';

$product = null;

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);

    $product = mysqli_fetch_assoc($result);

} else {
    echo "Product not found!";
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Product Details - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Product Details</h1>

    <?php if ($product) { ?>

        <div class="product">

            <img
    src="assets/images/<?php echo htmlspecialchars($product['image']); ?>?v=2"
    alt="<?php echo htmlspecialchars($product['product_name']); ?>"
    style="width:250px; height:220px; object-fit:contain;"
>
            <h2>
                <?php echo htmlspecialchars($product['product_name']); ?>
            </h2>

            <p>
                Price: Rs. <?php echo number_format($product['price']); ?>
            </p>

            <!-- Add to Cart Button -->
            <form action="add_to_cart.php" method="GET">

                <input type="hidden" name="id"
                       value="<?php echo $product['id']; ?>">

                <button type="submit">Add to Cart</button>

            </form>

        </div>

    <?php } else { ?>

        <p>Product not found!</p>

    <?php } ?>

    <br>

    <a href="index.php">Back to Home</a>

    <a href="cart.php">View Cart</a>

</body>
</html>
