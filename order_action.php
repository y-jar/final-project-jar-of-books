<?php
session_start();
require "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Session expired."]);
    exit;
}

// vars
$user_id = $_SESSION["user_id"];
$address_status = $_POST["address_confirm"] ?? "";
$cart = $_SESSION["cart"] ?? [];

// ===============CHECKS============================

// valid address check

// validate cart

// ================Main logic==========================

// calc total from session cart

// TRANSACTION: 


// a try block to prep an insert into the orders table and then do it.
try {
    // insert into order header

    // prep item statment to insert into orders

    // for each loop for each cart $item

    // commit

    // clear cart

    // send results [msg and order id]
} catch (Exception $e) {
    // roll back conn

    // send error msg.
}
?>