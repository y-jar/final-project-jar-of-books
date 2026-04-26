<?php
session_start();
require "db.php";

//check
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$cart = $_SESSION["cart"] ?? []; // Holds user's kart

// check if cart is empty
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

//get the user's saved address info for the dropdown
$stmt = $conn->prepare("SELECT address_line, city, zip_code FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();

// get cart items 
// SUBJECT TO CHANGE 
$ids = implode(",", array_map('intval', array_keys($cart)));
$result = $conn->query("SELECT book_id, title, price FROM books WHERE book_id IN ($ids)");
$cart_items = [];
$total = 0; // just in case
//add all item data into a var
while ($row = $result->fetch_assoc()) {
    $qty = $cart[$row["book_id"]];
    $row["quantity"] = $qty;
    $row["subtotal"] = $row["price"] * $qty;
    $total += $row["subtotal"];
    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Finalize Order - Jar of Books</title>
</head>
<body>
    <h2>Review Your Order</h2>
    
    <!-- Item List 
    -->
    <h3>Items</h3>
        <?php foreach ($cart_items as $item): ?>
            <p>
                <?php echo htmlspecialchars($item["title"]); ?>
                x<?php echo $item["quantity"]; ?>
                - $<?php echo number_format($item["subtotal"], 2); ?>
            </p>
        <?php endforeach; ?>
        <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>

    <!-- Shipping, Might change, idk. we'll see...
    -->
    <h3>Ship To:</h3>
        <select id="address_select">
            <?php if ($user_info["address_line"]): ?>
                <option value="saved">
                    <?php echo htmlspecialchars($user_info["address_line"] . ", " . $user_info["city"]); ?>
                </option>
            <?php else: ?>
                <option value="">No address found. Please update in Account Settings.</option>
            <?php endif; ?>
        </select>
        <p><a href="edit_acc.php">Edit Shipping Address</a></p>

    <!-- Payment ?
    -->

    <!-- Place Order 
    -->
    <button id="placeOrderBtn">Place Order</button>
    <p id="message"></p>

    <!-- logic, will handle the overview of the order using ajax -->
    <script>
        document.getElementById("placeOrderBtn").addEventListener("click", function() {
            var address = document.getElementById("address_select").value;

            if (address === "") {
                document.getElementById("message").textContent = "Please add an address first!";
                return;
            }

            var xhttp = new XMLHttpRequest();
            var param = "address_confirm=" + encodeURIComponent(address);

            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var res = JSON.parse(this.responseText);
                    document.getElementById("message").textContent = res.message;
                    if (res.success) {
                        window.location.href = "order_confirm.php?order_id=" + res.order_id;
                    }
                }
            };

            xhttp.open("POST", "order_action.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send("address_confirm=" + encodeURIComponent(address));
        });
    </script>
</body>
</html>