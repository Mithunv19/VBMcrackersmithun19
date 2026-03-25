<?php
require("includes/common.php");

// Fetch All Products
$query = "SELECT * FROM item ORDER BY id ASC";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VBM RASI - Price List Catalog</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Cinzel:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .catalog-container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 50px;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            position: relative;
            min-height: 100vh;
        }
        /* WATERMARK */
        .catalog-container::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 500px;
            height: 500px;
            background: url('images/vbm_logo.png') no-repeat center center;
            background-size: contain;
            opacity: 0.05;
            transform: translate(-50%, -50%) rotate(-30deg);
            z-index: 0;
            pointer-events: none;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #8b0000;
            padding-bottom: 20px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }
        .header img {
            height: 80px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-family: 'Cinzel', serif;
            color: #8b0000;
            margin: 0;
            font-size: 32px;
            letter-spacing: 2px;
        }
        .header p {
            margin: 5px 0;
            color: #555;
            font-weight: 500;
        }

        .catalog-title {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }
        .catalog-title h2 {
            display: inline-block;
            background: #8b0000;
            color: #fff;
            padding: 10px 30px;
            border-radius: 50px;
            text-transform: uppercase;
            font-size: 20px;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 1;
        }
        th {
            background: #333;
            color: #fff;
            padding: 15px;
            text-align: left;
            text-transform: uppercase;
            font-size: 14px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
            font-size: 15px;
        }
        tr:nth-child(even) {
            background: rgba(0,0,0,0.02);
        }
        .price-col {
            font-weight: 700;
            color: #8b0000;
            text-align: right;
        }
        .mrp-col {
            text-decoration: line-through;
            color: #888;
            font-size: 13px;
            text-align: right;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            font-size: 12px;
            color: #777;
            position: relative;
            z-index: 1;
        }

        @media print {
            body { background: none; padding: 0; }
            .catalog-container { box-shadow: none; padding: 20px; }
            .no-print { display: none; }
            .catalog-container::before { opacity: 0.05 !important; -webkit-print-color-adjust: exact; }
        }

        .btn-box {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn {
            background: #8b0000;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: 0.3s;
            text-align: center;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            transform: translateY(-3px);
            background: #660000;
        }
        .btn-back {
            background: #333;
        }
    </style>
</head>
<body onload="window.print()">

<div class="catalog-container">
    <div class="header">
        <img src="images/vbm_logo.png" alt="VBM RASI Logo">
        <h1>VBM RASI CRACKERS</h1>
        <p>Sathya Towers, Nagamalai Puthukotttai, Madurai - 625019</p>
        <p>Phone: 0452-2458937 | Web: www.vbmrasicrackers.com</p>
    </div>

    <div class="catalog-title">
        <h2>Crackers Price List Catalog</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Code</th>
                <th style="width: 50%;">Product Name</th>
                <th style="width: 20%; text-align: right;">MRP (₹)</th>
                <th style="width: 20%; text-align: right;">Our Price (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= strtoupper($item['code']) ?></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td class="mrp-col">₹<?= number_format($item['mrp']) ?></td>
                <td class="price-col">₹<?= number_format($item['price']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Copyright © <?= date('Y') ?> VBM RASI Crackers. All Rights Reserved.</p>
        <p>Prices are subject to change based on seasonal availability.</p>
    </div>
</div>

<div class="btn-box no-print">
    <button onclick="window.print()" class="btn">🖨 Save as PDF</button>
    <a href="index.php" class="btn btn-back">← Back to Home</a>
</div>

</body>
</html>
