```php
<?php
session_start();

include 'config/database.php';

// Get all products from database
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>MarketPro - Online Shopping</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Top Bar -->
    <div class="top">
        Welcome to MarketPro - Online Shopping
    </div>

    <!-- Header -->
    <header>

        <h1>Market<span>Pro</span></h1>

        <input type="text" placeholder="Search Products">
<?php if (isset($_SESSION['user_id'])) { ?>

    <span>
        Welcome,
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
    </span>

    <a href="profile.php">My Profile</a>

    <a href="logout.php">Logout</a>

        <?php } else { ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php } ?>

        <a href="cart.php">Cart</a>

    </header>

    <!-- Navigation -->
    <nav>

        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="#categories">Categories</a>
        <a href="#footer">Contact</a>
    </nav>

    <!-- Banner -->
    <div class="banner">

        <h2>Welcome to MarketPro</h2>

        <p>
            Find your favourite products at affordable prices.
        </p>

        <a href="products.php">Shop Now</a>

    </div>

    <!-- Main Container -->
    <div class="container" id="categories">

        <!-- Categories -->
        <h2>Our Categories</h2>

        <div class="categories">

            <div>Electronics</div>
            <div>Fashion</div>
            <div>Home Accessories</div>
            <div>Books</div>

        </div>

        <!-- Products -->
        <h2>Our Products</h2>

        <div class="products">

            <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                <div class="product">

                    <img
                        src="assets/images/<?php echo htmlspecialchars($product['image']); ?>?v=2"
                        alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                    >

                    <h3>
                        <?php echo htmlspecialchars($product['product_name']); ?>
                    </h3>

                    <p>
                        Price: Rs.
                        <?php echo number_format($product['price']); ?>
                    </p>

                    <a href="product_details.php?id=<?php echo $product['id']; ?>">
                        View Details
                    </a>

                </div>

            <?php } ?>

        </div>

    </div>

    <!-- Footer -->
    <footer id="footer">

        <h2>MarketPro</h2>

        <p>Your online shopping marketplace.</p>

        <p>Contact: support@marketpro.com</p>

        <p>
            © <?php echo date("Y"); ?> MarketPro
        </p>

    </footer>

</body>
</html>
```