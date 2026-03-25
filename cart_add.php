<?php
require "includes/common.php";

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (!isset($_POST['item_id'], $_POST['qty'])) {
    header("location: products.php");
    exit;
}

$item_id = (int) $_POST['item_id'];
$qty     = (int) $_POST['qty'];

if ($qty <= 0) {
    header("location: products.php");
    exit;
}

/* Check if item already in cart */
$check_sql = "
    SELECT id, quantity 
    FROM cart_items 
    WHERE user_id = '$user_id' 
      AND item_id = '$item_id'
";
$check_res = mysqli_query($con, $check_sql);

if (mysqli_num_rows($check_res) > 0) {
    // Update quantity
    $row = mysqli_fetch_assoc($check_res);
    $new_qty = $row['quantity'] + $qty;

    mysqli_query($con, "
        UPDATE cart_items 
        SET quantity = '$new_qty' 
        WHERE id = '{$row['id']}'
    ");
} else {
    // Insert new cart item
    mysqli_query($con, "
        INSERT INTO cart_items (user_id, item_id, quantity)
        VALUES ('$user_id', '$item_id', '$qty')
    ");
}

/* Redirect to cart page */
header("location: cart.php");
exit;
