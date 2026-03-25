<?php
session_start();
require("includes/common.php");

if (!isset($_SESSION['user_id']) && !isset($_GET['id'])) {
    die("Access Denied");
}

/* 
   Logic: 
   1. If accessed via session 'invoice_no' (after direct order), use that.
   2. If accessed via ?id=<order_db_id> (history), fetch by ID.
*/

$condition = "";
if (isset($_GET['id'])) {
    $oid = (int)$_GET['id'];
    $condition = "id = '$oid'";
} elseif (isset($_SESSION['invoice_no'])) {
    $inv = $_SESSION['invoice_no'];
    $condition = "invoice_no = '$inv'";
} else {
    die("No invoice specified.");
}

// Fetch Order
$order_query = "SELECT * FROM orders WHERE $condition LIMIT 1";
$order_res = mysqli_query($con, $order_query);
$order = mysqli_fetch_assoc($order_res);

if (!$order) die("Invoice not found.");

$order_id = $order['id'];
$user_id = $order['user_id'];

// Fetch User
$user_query = "SELECT * FROM users WHERE id = '$user_id'";
$user_res = mysqli_query($con, $user_query);
$user = mysqli_fetch_assoc($user_res);

// Fetch Items
$items_query = "SELECT order_items.*, item.name 
                FROM order_items 
                JOIN item ON order_items.item_id = item.id 
                WHERE order_id = '$order_id'";
$items_res = mysqli_query($con, $items_query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Invoice #<?= $order['invoice_no'] ?></title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        background: #555;
        padding: 20px;
    }
    .invoice-container {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
    }
    /* WATERMARK LOGO */
    .invoice-container::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 400px;
        height: 400px;
        background: url('images/vbm_logo.png') no-repeat center center;
        background-size: contain;
        opacity: 0.1; /* Dim and transparent */
        filter: grayscale(100%); /* Desaturated */
        transform: translate(-50%, -50%);
        z-index: 0;
        pointer-events: none;
    }
    .header, .bill-to, table, .footer {
        position: relative;
        z-index: 1;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #8b0000;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }
    .company-details h1 {
        margin: 0;
        color: #8b0000;
        font-size: 28px;
        text-transform: uppercase;
    }
    .company-details p {
        margin: 5px 0 0;
        color: #555;
        font-size: 14px;
    }
    .invoice-details {
        text-align: right;
    }
    .invoice-details h2 {
        margin: 0;
        color: #333;
        font-size: 24px;
    }
    .invoice-details p {
        margin: 5px 0 0;
        color: #666;
    }
    
    .bill-to {
        margin-bottom: 30px;
    }
    .bill-to h3 {
        margin: 0 0 10px;
        color: #8b0000;
        font-size: 18px;
        text-transform: uppercase;
    }
    .bill-to p {
        margin: 0;
        color: #333;
        line-height: 1.5;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    table th {
        background: #333;
        color: #fff;
        padding: 12px;
        text-align: left;
        text-transform: uppercase;
        font-size: 14px;
    }
    table td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        color: #333;
    }
    table tr:nth-child(even) { background: rgba(0,0,0,0.02); } /* Lighter background to show watermark */
    .text-right { text-align: right; }
    .total-row td {
        border-top: 2px solid #333;
        font-weight: 700;
        font-size: 18px;
        padding-top: 15px;
    }

    .footer {
        text-align: center;
        color: #777;
        font-size: 12px;
        margin-top: 50px;
        border-top: 1px solid #eee;
        padding-top: 20px;
    }

    @media print {
        body { background: #fff; padding: 0; }
        .invoice-container { box-shadow: none; padding: 0; }
        .no-print { display: none; }
        .invoice-container::before { opacity: 0.1 !important; -webkit-print-color-adjust: exact; }
    }

    .btn-print {
        display: block;
        width: 200px;
        margin: 20px auto 0;
        background: #28a745;
        color: #fff;
        text-align: center;
        padding: 12px;
        text-decoration: none;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        border: none;
        font-size: 16px;
    }
    .btn-print:hover { background: #218838; }
</style>
</head>
<body>

<div class="invoice-container">
    <div class="header">
        <div class="company-details">
            <img src="images/vbm_logo.png" style="height: 80px; margin-bottom: 10px;">
            <h1>VBM RASI Crackers</h1>
            <p>Sathya Towers, Theni main road,<br>Nagamalai puthukotttai, Madurai,<br>Tamil nadu- 625019</p>
            <p>Phone: 0452- 2458937 | Web: www.vbmrasicrackers.com</p>
        </div>
        <div class="invoice-details">
            <h2>INVOICE</h2>
            <p>#<?= htmlspecialchars($order['invoice_no']) ?></p>
            <p>Date: <?= date("d M, Y h:i A", strtotime($order['order_date'])) ?></p>
        </div>
    </div>

    <div class="bill-to">
        <h3>Bill To:</h3>
        <p><strong><?= htmlspecialchars($user['name']) ?></strong></p>
        <p><?= htmlspecialchars($user['email']) ?></p>
        <p><?= htmlspecialchars($user['contact']) ?></p>
        <!-- Add Address here if available in DB -->
    </div>

    <table>
        <thead>
            <tr>
                <th width="50%">Item Description</th>
                <th width="15%" class="text-right">Price</th>
                <th width="10%" class="text-right">Qty</th>
                <th width="25%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($items_res)): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td class="text-right">₹<?= number_format($item['price']) ?></td>
                <td class="text-right"><?= $item['quantity'] ?></td>
                <td class="text-right">₹<?= number_format($item['price'] * $item['quantity']) ?></td>
            </tr>
            <?php endwhile; ?>
            
            <tr class="total-row">
                <td colspan="3" class="text-right">Grand Total</td>
                <td class="text-right">₹<?= number_format($order['total_amount']) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>This is a computer-generated invoice and requires no signature.</p>
    </div>

    <button onclick="window.print()" class="btn-print no-print">🖨 Print Invoice</button>
    <a href="products.php" class="btn-print no-print" style="background:#555; margin-top:10px;">← Back to Shop</a>
</div>

</body>
</html>
