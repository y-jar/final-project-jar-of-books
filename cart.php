<?php
session_start();

// boot them out if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jar of Books</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($_SESSION["username"]); ?>'s Cart - Jar of Books</h1>
    <a href="order_page.php">Checkout</a>
</body>
</html>
