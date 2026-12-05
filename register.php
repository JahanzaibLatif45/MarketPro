
<?php
include 'config/database.php';

$message = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {

        $message = "Email already exists!";

    } else {

        $query = "INSERT INTO users (name, email, password)
                  VALUES ('$name', '$email', '$password')";

        if (mysqli_query($conn, $query)) {
            $message = "Registration Successful!";
        } else {
            $message = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - MarketPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Create Your Account</h1>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>

</form>

<br>

<a href="index.php">Back to Home</a>

</body>
</html>
