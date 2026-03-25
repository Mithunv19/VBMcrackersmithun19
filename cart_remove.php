<?php
require("includes/common.php");

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$cart_id = (int) $_GET['id'];

mysqli_query($con, "
    DELETE FROM cart_items 
    WHERE id = '$cart_id' 
    AND user_id = '$user_id'
");

header("location: cart.php");
exit;
