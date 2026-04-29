<!-- This page is what will hold all the books to add to the locally stored cart.  -->

<?php
session_start();

// boot them out if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// fetch all books and place in $books
$result = $conn->query("
    SELECT b.book, b.title, b.price, b.stock_status, a.first_name, a.last_name
    FROM books b
    LEFT JOIN authors a ON b.author_id = a.author_id
    ORDER BY a.last_name ASC
");
$books = $result->fetch_all(MYSQL_ASSOC);
?>

<!-- Doc -->
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Jar of Books</title>
</head>
<body>

    <h1>Jar Of Books</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
    <p>You are logged in.</p>

    <!-- nav -->
    <nav>
        <!-- Cart -->
        <a href="cart.php"> View Cart
            <?php 
                $cartCount = 0;
                
                if (!empty($_SESSION["cart"])) {
                    // add number of items in cart..
                    foreach ($_SESSION["cart"] as $item) {
                        $cartCount += $item["quantity"]
                    }
                }
            ?>
        </a>
        
        <!-- Account stuff -->
    </nav>
    <a href="logout.php">Logout</a>
    <a href="cart.php">Your Cart</a> <!--  -->
    <a href="edit_acc.php">Edit ur Account</a>


    <!-- Script to handle the interactions from my user -->
    <script>
        // add to cart
        function addToCart

        // update the cart count when adding books.
    </script>


</body>
</html>
