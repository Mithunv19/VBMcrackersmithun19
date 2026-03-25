<?php
require "includes/common.php";

/* Fetch products from DB */
$query = "SELECT id, code, name, mrp, price, image, stock_status FROM item ORDER BY id ASC";
$result = mysqli_query($con, $query);

?>
<!DOCTYPE html>
<html>
<head>
<title>VBM RASI Crackers – Order Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
/* CLEAN READABLE THEME */
body {
    background: #f8f9fa; /* Very light grey for eye comfort */
    font-family: 'Roboto', sans-serif;
    color: #333;
    padding-top: 110px;
}

/* SEARCH BAR container */
.search-container {
    background: #fff;
    padding: 15px;
    border-bottom: 1px solid #ddd;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.search-box {
    max-width: 600px;
    margin: 0 auto;
    position: relative;
}
.search-box input {
    height: 45px;
    border: 2px solid #ccc;
    border-radius: 5px;
    padding-left: 45px;
    font-size: 16px;
    color: #000;
}
.search-box input:focus {
    border-color: #8b0000;
    box-shadow: none;
}
.search-box .fa-search {
    position: absolute;
    left: 15px;
    top: 13px;
    color: #888;
    font-size: 18px;
}

/* STICKY SUMMARY BAR */
.summary-bar {
    background: #fff;
    border: 1px solid #ddd;
    border-top: 3px solid #8b0000; /* Red accent */
    padding: 15px;
    position: sticky;
    top: 110px;
    z-index: 900;
    display: flex;
    justify-content: center;
    gap: 40px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.summary-item {
    font-size: 18px;
    color: #555;
    font-weight: 500;
}
.summary-value {
    font-weight: 800;
    color: #000;
    font-size: 20px;
    margin-left: 5px;
}
.summary-value.total {
    color: #d32f2f; /* Red for Total */
}
.summary-value.save {
    color: #2e7d32; /* Green for Savings */
}

/* TABLE STYLING */
.table-container {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 0;
}
.clean-table {
    margin-bottom: 0;
    width: 100%;
}
.clean-table thead th {
    background: #8b0000; /* Deep Red Header */
    color: #fff;
    padding: 15px;
    font-size: 15px;
    text-transform: uppercase;
    text-align: center;
    border: none;
    font-weight: 600;
}
.clean-table tbody td {
    padding: 15px;
    vertical-align: middle !important;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 15px;
    color: #333;
    font-weight: 500;
}
/* Alternating Row Colors for Readability */
.clean-table tbody tr:nth-child(even) {
    background: #f9f9f9;
}
.clean-table tbody tr:hover {
    background: #fff3cd; /* Subtle yellow highlight on hover */
}

/* IMAGES */
.product-thumb {
    width: 70px;
    height: 70px;
    object-fit: contain;
    border: 1px solid #ddd;
    background: #fff;
    padding: 2px;
    border-radius: 4px;
}

/* TEXT STYLES */
.p-name {
    text-align: left;
    font-size: 16px;
    font-weight: 700;
    color: #000;
}
.p-code {
    text-align: left;
    font-size: 13px;
    color: #666;
    margin-top: 5px;
}
.mrp-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}
.offer-price {
    color: #d32f2f; /* Red Price */
    font-weight: 700;
    font-size: 18px;
}
.row-total-val {
    font-weight: 800;
    color: #000;
    font-size: 18px;
}

/* INPUTS & BUTTONS */
.qty-input {
    width: 70px;
    text-align: center;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-weight: bold;
    font-size: 15px;
}
.qty-input:focus {
    border-color: #8b0000;
    outline: none;
}
.btn-add {
    background: #28a745; /* Standard Green for Action */
    color: #fff;
    border: none;
    padding: 8px 20px;
    border-radius: 4px;
    font-weight: 600;
    transition: 0.2s;
}
.btn-add:hover {
    background: #218838;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .summary-bar { flex-direction: column; gap: 5px; text-align: center; top:90px; }
    .clean-table thead { display: none; }
    .clean-table tbody td { display: block; text-align: right; padding: 10px 15px; border:none; }
    .clean-table tbody tr { display: block; border: 1px solid #ddd; margin-bottom: 15px; }
    .product-thumb { width: 50px; height: 50px; float: left; }
    
    /* Mobile Labels */
    .clean-table td::before {
        content: attr(data-label);
        float: left;
        font-weight: 700;
        color: #555;
    }
}
</style>
</head>

<body>
<?php include "includes/header.php"; ?>

<!-- SEARCH AREA -->
<div class="search-container">
    <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" id="search" class="form-control" placeholder="Search for items...">
    </div>
</div>

<!-- STICKY SUMMARY -->
<div class="summary-bar">
    <div class="summary-item">Net Total: <span class="summary-value" id="netTotal">0</span></div>
    <div class="summary-item">Savings: <span class="summary-value save" id="saveTotal">0</span></div>
    <div class="summary-item">Payable: <span class="summary-value total" id="grandTotal">0</span></div>
</div>

<div class="container mb-5" style="padding-bottom: 50px;">
    <div class="table-container">
        <div class="table-responsive">
            <table class="table clean-table" id="productTable">
                <thead>
                    <tr>
                        <th width="10%">Image</th>
                        <th width="10%">Code</th>
                        <th width="35%" style="text-align:left; padding-left:20px;">Product Name</th>
                        <th width="10%">MRP</th>
                        <th width="10%">Price</th>
                        <th width="10%">Qty</th>
                        <th width="10%">Total</th>
                        <th width="5%">Cart</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require "includes/product_img_helper.php";

                        /* Fetch products from DB */
                        $query = "SELECT id, code, name, mrp, price, image, stock_status FROM item ORDER BY id ASC";
                        $result = mysqli_query($con, $query);
                    ?>
                    <?php while($row = mysqli_fetch_assoc($result)){ 
                        $code = strtolower($row['code']);
                        $imgSrc = getProductImage($code, $row['image']);
                        $nameAttr = htmlspecialchars(strtolower($row['name']));
                        $codeAttr = htmlspecialchars($code);
                    ?>
                    <tr data-code="<?= $codeAttr ?>" 
                        data-name="<?= $nameAttr ?>"
                        data-mrp="<?= $row['mrp'] ?>" 
                        data-price="<?= $row['price'] ?>">
                        
                        <td data-label="Image" style="position:relative;">
                            <img src="<?= $imgSrc ?>" class="product-thumb" onerror="this.src='images/vbm_logo.png'">
                            <?php if($row['stock_status'] == 'Out of Stock'): ?>
                                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:rgba(211,47,47,0.85); color:#fff; padding:5px 10px; border-radius:4px; font-weight:bold; font-size:12px; width:80%; text-align:center;">OUT OF STOCK</div>
                            <?php endif; ?>
                        </td>
                        
                        <td data-label="Code" style="font-weight:bold; color:#555;">
                            <?= htmlspecialchars($row['code']) ?>
                        </td>
                        
                        <td data-label="Product">
                            <div class="p-name"><?= htmlspecialchars($row['name']) ?></div>
                        </td>
                        
                        <td data-label="MRP" class="mrp-price">₹<?= $row['mrp'] ?></td>
                        
                        <td data-label="Price" class="offer-price">₹<?= $row['price'] ?></td>
                        
                        <td data-label="Quantity">
                            <?php if($row['stock_status'] == 'In Stock'): ?>
                                <input type="number" min="0" value="0" class="qty qty-input" oninput="recalculate()">
                            <?php else: ?>
                                <input type="number" value="0" class="qty qty-input" disabled style="background:#eee; cursor:not-allowed;">
                            <?php endif; ?>
                        </td>
                        
                        <td data-label="Total" class="row-total-val" style="color:#222;">
                            ₹<span class="rowTotal">0</span>
                        </td>
                        
                        <td data-label="Action">
                            <?php if($row['stock_status'] == 'In Stock'): ?>
                                <form action="cart_add.php" method="POST">
                                    <input type="hidden" name="item_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="qty" class="hiddenQty" value="0">
                                    <button class="btn-add">ADD</button>
                                </form>
                            <?php else: ?>
                                <button class="btn-add" disabled style="background:#888; cursor:not-allowed;">STOCK OUT</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
/* 🔍 SEARCH FUNCTION */
document.getElementById("search").addEventListener("keyup", function(){
 let v = this.value.toLowerCase();
 document.querySelectorAll("#productTable tbody tr").forEach(r=>{
   r.style.display =
     r.dataset.name.includes(v) || r.dataset.code.includes(v)
     ? "" : "none";
 });
});

/* 🔢 CALCULATION ENGINE */
function recalculate(){
 let net = 0, save = 0, total = 0;

 document.querySelectorAll("#productTable tbody tr").forEach(row=>{
   let qtyInput = row.querySelector(".qty");
   if(!qtyInput) return;

   let qty = parseInt(qtyInput.value) || 0;

   let mrp = parseInt(row.dataset.mrp) || 0;
   let price = parseInt(row.dataset.price) || 0;

   let rowTotal = (qty > 0) ? qty * price : 0;

   // Update Row
   let rowTotalSpan = row.querySelector(".rowTotal");
   if(rowTotalSpan) rowTotalSpan.innerText = rowTotal;
   
   let hiddenQty = row.querySelector(".hiddenQty");
   if(hiddenQty) hiddenQty.value = qty;

   // Update Global
   if(qty > 0){
     net += qty * mrp;
     save += qty * (mrp - price);
     total += rowTotal;
   }
 });

 // Update Header
 document.getElementById("netTotal").innerText = net;
 document.getElementById("saveTotal").innerText = save;
 document.getElementById("grandTotal").innerText = total;
}

/* ⏳ Init */
window.onload = recalculate;
</script>

</body>
</html>
