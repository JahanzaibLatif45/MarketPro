
<?php
session_start();

include 'config/database.php';

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' AND role = 'admin'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $error = "Incorrect Password!";
        }

    } else {
        $error = "Admin Account Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Login - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>MarketPro Admin Login</h1>

    <form method="POST">

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="login">
            Admin Login
        </button>

    </form>

    <p style="color:red;">
        <?php echo $error; ?>
    </p>

    <a href="index.php">Back to Website</a>

</body>
</html>
