<?php
require("includes/common.php");

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$grand_total = 0;
$cart_data = [];

$query = "
SELECT 
    cart_items.id AS cart_id,
    cart_items.quantity,
    item.id AS item_id,
    item.code,
    item.name,
    item.price,
    item.image
FROM cart_items
INNER JOIN item ON cart_items.item_id = item.id
WHERE cart_items.user_id = '$user_id'
";

$result = mysqli_query($con, $query);
$has_items = ($result && mysqli_num_rows($result) > 0);
?>
<!DOCTYPE html>
<html>
<head>
<title>Cart | VBM RASI Crackers</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<style>
body{background:#fffbe6;padding-top:95px;}
.cart-box{background:#fff;padding:25px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,.15);}
table th{background:#6b0000;color:#fff;text-align:center;}
table td{text-align:center;vertical-align:middle!important;}
table img{height:70px;border-radius:6px;}
.total-row{font-size:18px;background:#fff3cd;}
.action-bar{display:flex;justify-content:space-between;margin-top:20px;}
</style>
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">
<div class="cart-box">

<h2 class="text-center">🛒 Your Cart</h2>
<hr>

<?php if ($has_items) { ?>

<table class="table table-bordered">
<thead>
<tr>
<th>Image</th>
<th>Cracker Name</th>
<th>Price ₹</th>
<th>Qty</th>
<th>Total ₹</th>
<th>Remove</th>
</tr>
</thead>
<tbody>


<?php
require "includes/product_img_helper.php";

while($row = mysqli_fetch_assoc($result)) {
    $item_total = $row['price'] * $row['quantity'];
    $grand_total += $item_total;

    $imgSrc = getProductImage($row['code'], $row['image']);

    $cart_data[] = [
        'id'=>$row['item_id'],
        'name'=>$row['name'],
        'price'=>$row['price'],
        'qty'=>$row['quantity'],
        'image'=>$imgSrc,
        'total'=>$item_total
    ];
?>
<tr>
<td><img src="<?= $imgSrc; ?>"></td>
<td><?= htmlspecialchars($row['name']); ?></td>

<td><?= number_format($row['price']); ?></td>
<td><?= $row['quantity']; ?></td>
<td><?= number_format($item_total); ?></td>
<td>
<a href="cart_remove.php?id=<?= $row['cart_id']; ?>" class="btn btn-danger btn-xs">❌</a>
</td>
</tr>
<?php } ?>

<tr class="total-row">
<td colspan="4" class="text-right"><b>Grand Total</b></td>
<td colspan="2"><b>₹ <?= number_format($grand_total); ?></b></td>
</tr>
</tbody>
</table>

<?php
$_SESSION['total_amount'] = $grand_total;
$_SESSION['cart_data']   = $cart_data;
?>

<div class="action-bar">
<a href="products.php" class="btn btn-default btn-lg">← Continue Shopping</a>
<a href="payment.php" class="btn btn-success btn-lg">💳 Pay Now & Place Order</a>
</div>

<?php } else { ?>

<h4 class="text-center">Your cart is empty 😔</h4>

<?php } ?>

</div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>
