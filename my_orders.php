<?php
session_start();
require("includes/common.php");

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>

<body class="container" style="margin-top:40px;">

<h2>📦 My Orders</h2>
<hr>

<table class="table table-bordered">
<tr>
    <th>Order ID</th>
    <th>Invoice No</th>
    <th>Total Amount</th>
    <th>Order Date</th>
    <th>Bill</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['invoice_no']; ?></td>
    <td>₹ <?php echo $row['total_amount']; ?></td>
    <td><?php echo $row['order_date']; ?></td>
    <td>
        <a href="bill.php?order_id=<?php echo $row['id']; ?>"
           class="btn btn-success btn-sm">
           Generate Bill
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
