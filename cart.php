<?php
session_start();
require "db.php"; // why am i keep forgetting this??

// boot them out if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// vars, and add the total via a for each within $cart["quantity"]
$cart  = $_SESSION["cart"] ?? [];
$total = 0.0;
foreach ($cart as $item) {
    $total += $item["price"] * $item["quantity"];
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
    <?php if (empty($cart)): ?>
        <p>Your cart is empty! <a href="dashboard.php">Browse books</a></p>

    <?php else: ?>
        <div id="cart-items">
            <!-- each iteration of an item in the cart will be shown options like:
             remove, add / minus, and show the total -->
            <?php foreach ($cart as $book_id => $item): ?>
                <div id="cart-row-<?php echo $book_id; ?>">
                    <!-- title -->
                    <strong><?php echo htmlspecialchars($item["title"]); ?></strong><br>
                    $<?php echo number_format($item["price", 2]); ?> each<br>

                    <!-- update quantity -->
                    Qty:
                    <!-- minus -->
                    <button onclick="updateQty(<?php echo $book_id; ?>, -1)">-</button>
                    <span id="qty-<?php echo $book_id; ?>"><?php echo $item["quantity"]; ?></span>
                    <!-- add -->
                    <button onclick="updateQty(<?php echo $book_id; ?>, 1)">+</button>

                    <!-- remove item -->
                    <button onclick="removeItem(<?php echo $book_id; ?>)">Remove</button>

                    <!-- the subtotal -->
                    Subtotal: $<span id="sub-<?php echo $book_id; ?>"><?php echo number_format($item["price"] * $item["quantity"], 2); ?></span>
                    <!-- message -->
                    <br><span id="msg-<?php echo $book_id; ?>" style="color:green;"></span>
                </div>
                <hr>
            <?php endforeach; ?>
        </div>

        <h3>Total: $<span id="cart-total"><?php echo number_format($total, 2); ?></span></h3>
        
        <a href="order_page.php"><button>Proceed to Checkout</button></a>
    <?php endif; ?>
    
    <!-- the script: -->
    <script>
        // re calc total
        function recalcTotal() {
            // vars [subs, total]

            // for each sub in subs add to total

            // update cart total
        }

        // update the quantity [used by user when clicked in the "cart-items" menu]
        function updateQty(bookId, modify) {
            //
        }

        // remove an item :O [used by user when clicked in the "cart-items" menu]
        function removeItem(bookId) {
            //
        }
    </script>

</body>
</html>
