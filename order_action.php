<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Session expired."]);
    exit;
}

$user_id = $_SESSION["user_id"];
$address_status = $_POST["address_confirm"] ?? "";

// In a real app, you'd insert into an 'orders' table here
// For now, we confirm the transaction is ready for Phase 2 (Stripe)
if ($address_status === "saved") {
    echo json_encode([
        "success" => true, 
        "message" => "Order Placed! Thank you for shopping at Jar of Books.",
        "order_id" => rand(1000, 9999) // Temporary placeholder
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid shipping selection."]);
}
?>