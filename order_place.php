<?php
require("includes/common.php");

if(!isset($_SESSION['user_id'])){
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

mysqli_query($con,"
    UPDATE users_items
    SET status='Ordered'
    WHERE user_id='$user_id' AND status='Added to cart'
");

/* success message flag */
$_SESSION['order_success'] = true;

header("location: cart.php");
exit;
