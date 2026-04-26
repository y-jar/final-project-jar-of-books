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
    <title>Dashboard - Jar of Books</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <p>You are logged in.</p>
    <a href="logout.php">Logout</a>
    <a href="cart.php">Your Cart</a> <!--  -->
    <a href="edit_acc.php">Edit ur Account</a>
</body>
</html>
