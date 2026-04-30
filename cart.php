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
    <h1><?php echo htmlspecialchars($_SESSION["username"]); ?>'s Cart</h1>
    <a href="dashboard.php">← Back to Browsing</a>
    <a href="cart.php">← Back to My Cart</a>

    <hr>

    <!-- if empty, ill show a link to the dashbord, else show the items in a for each
     will have div[cart-items] & div[cartrow], inside will have these options: updateQty, removeItem
     and it wull show the total. 
     next it will show the total for all books within the cartitems div, and then show the checkout -->
    
     
    <!-- the script: -->
    <script>
        // 
    </script>

</body>
</html>
