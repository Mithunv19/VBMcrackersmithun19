<?php
// This is a dummy file to PREVIEW the Payment Success Page design.
// It does not handle real payments or database updates.

$order_db_id = "1001";
$total = 5000;
$payment_mode = "Online";
$payment_id = "pay_G3s475823";
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Success | VBM RASI Crackers</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
.success-card {
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    text-align: center;
    max-width: 500px;
    width: 90%;
}
.icon-container {
    width: 80px;
    height: 80px;
    background: #e3f9e5;
    color: #28a745;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.icon-container svg {
    width: 40px;
    height: 40px;
    fill: currentColor;
}
h2 {
    color: #333;
    font-weight: 700;
    margin-bottom: 5px;
}
p.sub-text {
    color: #666;
    margin-bottom: 25px;
}
.receipt-box {
    background: #f8f9fa;
    border: 1px dashed #dee2e6;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    text-align: left;
}
.receipt-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 14px;
    color: #555;
}
.receipt-row.total {
    border-top: 1px solid #dee2e6;
    padding-top: 10px;
    font-weight: 700;
    color: #333;
    font-size: 16px;
}
.btn-primary {
    background: #ff4d4d;
    border-color: #ff4d4d;
    padding: 10px 30px;
    font-weight: 600;
    border-radius: 50px;
    transition: 0.3s;
}
.btn-primary:hover {
    background: #e60000;
    border-color: #e60000;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 77, 77, 0.3);
}
</style>
</head>
<body>

<div class="success-card">
    <div class="icon-container">
        <svg viewBox="0 0 24 24">
            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
        </svg>
    </div>
    <h2>Payment Successful!</h2>
    <p class="sub-text">Thank you for your purchase. Your order has been confirmed.</p>

    <div class="receipt-box">
        <div class="receipt-row">
            <span>Order ID:</span>
            <strong>#<?= $order_db_id ?></strong>
        </div>
        <div class="receipt-row">
            <span>Date:</span>
            <span><?= date('M d, Y h:i A') ?></span>
        </div>
        <div class="receipt-row">
            <span>Payment Mode:</span>
            <span><?= htmlspecialchars($payment_mode) ?></span>
        </div>
        <?php if($payment_id && $payment_mode == 'Online'): ?>
        <div class="receipt-row">
            <span>Transaction ID:</span>
            <span><?= substr($payment_id, 0, 15) ?>...</span>
        </div>
        <?php endif; ?>
        <div class="receipt-row total">
            <span>Total Amount:</span>
            <span>₹ <?= number_format($total) ?></span>
        </div>
    </div>

    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
</div>

</body>
</html>
