<?php 
require("admin_auth.php");

$search_date = "";
if(isset($_GET['order_date'])){
    $search_date = $_GET['order_date'];
}

$search_user_id = "";
if(isset($_GET['user_id'])){
    $search_user_id = $_GET['user_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Supreme Admin Dashboard | VBM Rasi Crackers</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { font-family: 'Montserrat', sans-serif; box-sizing: border-box; }
body { margin: 0; background: #050505; color: #fff; overflow-x: hidden; }

/* ================= BACKGROUND ================= */
.supreme-bg {
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100vh;
    background: radial-gradient(circle at center, #1a0b00 0%, #000 70%);
    z-index: -1;
}

/* ================= SIDEBAR ================= */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0; left: 0;
    background: rgba(10, 10, 10, 0.95);
    border-right: 1px solid #331a00;
    padding: 30px 20px;
    z-index: 100;
    box-shadow: 5px 0 30px rgba(0,0,0,0.5);
}

.brand-title {
    font-family: 'Cinzel', serif;
    font-size: 24px;
    color: #ff9800;
    text-align: center;
    margin-bottom: 50px;
    text-shadow: 0 0 10px #ff5722;
    letter-spacing: 1px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    color: #888;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.3s;
    margin-bottom: 10px;
    font-weight: 600;
    border: 1px solid transparent;
}

.nav-link:hover, .nav-link.active {
    background: linear-gradient(90deg, #331a00, transparent);
    color: #ff9800;
    border-color: #ff5722;
    box-shadow: 0 0 15px rgba(255, 87, 34, 0.2);
    text-decoration: none;
}

.nav-link i { font-size: 18px; width: 20px; text-align: center; }

/* ================= MAIN CONTENT ================= */
.main-content {
    margin-left: 260px;
    padding: 40px;
    min-height: 100vh;
}

.header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 50px;
}

.welcome-text h2 {
    font-family: 'Cinzel', serif;
    margin: 0;
    color: #fff;
    font-size: 32px;
}
.welcome-text p { color: #888; margin-top: 5px; }

.logout-btn {
    background: #d32f2f;
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(211, 47, 47, 0.4);
}
.logout-btn:hover {
    background: #b71c1c;
    color: white; transform: translateY(-2px);
}

/* ================= CARDS ================= */
.stat-card {
    background: linear-gradient(145deg, #111, #0a0a0a);
    padding: 25px;
    border-radius: 15px;
    border: 1px solid #331a00;
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.stat-icon {
    width: 60px; height: 60px;
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
    border-radius: 50%;
    display: flex; justify-content: center; align-items: center;
    font-size: 24px;
}

.stat-info h3 { margin: 0; font-size: 36px; color: #fff; }
.stat-info p { margin: 0; color: #888; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }

/* ================= ORDER CARDS ================= */
.order-card {
    background: #0a0a0a;
    border: 1px solid #222;
    border-radius: 15px;
    margin-bottom: 30px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transition: 0.3s;
}

.order-card:hover {
    border-color: #ff9800;
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(255, 152, 0, 0.1);
}

.order-header {
    background: #111;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #222;
}

.user-info h4 { margin: 0; color: #ff9800; font-size: 18px; font-weight: 700; }
.user-info span { color: #888; font-size: 13px; }

.order-meta { text-align: right; }
.invoice-badge { 
    background: rgba(255, 255, 255, 0.1); 
    padding: 5px 10px; 
    border-radius: 5px; 
    font-size: 12px; 
    color: #fff; 
    letter-spacing: 1px;
}

.order-body { padding: 20px 30px; }

.item-table { width: 100%; border-collapse: collapse; }
.item-table th { text-align: left; color: #666; font-size: 12px; padding-bottom: 10px; border-bottom: 1px solid #222; }
.item-table td { padding: 15px 0; border-bottom: 1px solid #1a1a1a; color: #ddd; font-size: 14px; }
.item-table td.price { color: #ff9800; font-weight: 600; }

.order-footer {
    padding: 20px 30px;
    background: #0f0f0f;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #222;
}

.total-label { color: #888; font-size: 14px; }
.total-amount { font-size: 24px; color: #fff; font-weight: 800; text-shadow: 0 0 10px rgba(255,255,255,0.2); }

/* ================= FILTER ================= */
.filter-bar {
    background: #111;
    padding: 15px 25px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 15px;
    border: 1px solid #333;
    margin-bottom: 40px;
}

.filter-bar input {
    background: transparent;
    border: none;
    color: #fff;
    outline: none;
}

.filter-btn {
    background: #ff9800;
    color: #000;
    border: none;
    padding: 8px 25px;
    border-radius: 20px;
    font-weight: 700;
    transition: 0.3s;
}
.filter-btn:hover {
    background: #ffb74d;
    box-shadow: 0 0 15px rgba(255, 152, 0, 0.4);
}

/* STATUS BADGES */
.badge-pending { background: #ff9800; color: #000; }
.badge-confirmed { background: #ff9800; color: #000; }
.badge-accepted { background: #28a745; color: #fff; }
.badge-rejected { background: #d32f2f; color: #fff; }

.status-label {
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: bold;
    text-transform: uppercase;
}

.order-actions {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px dashed #333;
}

.date-input-group {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.date-input-group div { flex: 1; }
.date-input-group label { font-size: 10px; color: #888; display: block; margin-bottom: 3px; }
.date-input-group input { 
    width: 100%; 
    background: #1a1a1a; 
    border: 1px solid #333; 
    color: #fff; 
    padding: 5px; 
    border-radius: 4px; 
    font-size: 12px;
}

</style>
</head>
<body>

<div class="supreme-bg"></div>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand-title">🎆 ROYAL ADMIN</div>
    
    <a href="#" class="nav-link active" onclick="showSection('orders'); return false;">
        <i class="fa fa-fire"></i> Orders
    </a>
    <a href="#" class="nav-link" id="orderAcceptLink" onclick="showSection('order_accept'); return false;">
        <i class="fa fa-check-circle"></i> Order Accept
    </a>
    <a href="#" class="nav-link" onclick="showSection('users'); return false;">
        <i class="fa fa-users"></i> Customers
    </a>
    <a href="#" class="nav-link" onclick="showSection('stocks'); return false;">
        <i class="fa fa-cubes"></i> Stocks
    </a>
    <a href="sales_analytics.php" class="nav-link">
        <i class="fa fa-chart-pie"></i> Sales Analytics
    </a>
    <a href="admin/admin_products.php" class="nav-link">
        <i class="fa fa-box"></i> Products
    </a>
    <a href="index.php" target="_blank" class="nav-link">
        <i class="fa fa-globe"></i> View Site
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <div class="header-bar">
        <div class="welcome-text">
            <h2>Welcome, <?= $_SESSION['admin_name']; ?></h2>
            <p>Here is what's happening in your store today.</p>
        </div>
        <a href="admin_logout.php" class="logout-btn">Logout <i class="fa fa-sign-out"></i></a>
    </div>

    <!-- NOTIFICATIONS -->
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; color: #28a745; border-radius: 10px;">
            <i class="fa fa-check-circle"></i> Action completed successfully!
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger" style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; color: #f44336; border-radius: 10px;">
            <i class="fa fa-exclamation-triangle"></i> 
            <?php 
                if($_GET['error'] == 'low_amount') echo "Order cannot be accepted! Total amount is below ₹500.";
                else echo "An error occurred. Please try again.";
            ?>
        </div>
    <?php endif; ?>

    <!-- USERS SECTION -->
    <div id="usersSection" style="display:none;">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-users"></i></div>
            <div class="stat-info">
                <?php
                $uq="SELECT COUNT(*) total FROM users";
                $ur=mysqli_query($con,$uq);
                $uc=mysqli_fetch_assoc($ur);
                ?>
                <h3><?= $uc['total']; ?></h3>
                <p>Total Registered Customers</p>
            </div>
        </div>
        
        <h3 style="color:#ff9800; margin-bottom:25px; font-family:'Cinzel', serif;">Customer Database</h3>
        
        <div class="table-responsive" style="background:rgba(20,20,20,0.6); padding:20px; border-radius:15px; border:1px solid #333;">
            <table class="table table-hover" style="color:#ddd; margin-bottom:0;">
                <thead>
                    <tr style="border-bottom:2px solid #ff9800;">
                        <th style="color:#ff9800; border:none; padding:15px;">ID</th>
                        <th style="color:#ff9800; border:none; padding:15px;">CUSTOMER NAME</th>
                        <th style="color:#ff9800; border:none; padding:15px;">EMAIL ADDRESS</th>
                        <th style="color:#ff9800; border:none; padding:15px;">CONTACT NO</th>
                        <th style="color:#ff9800; border:none; padding:15px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $u_list_q = "SELECT * FROM users ORDER BY id DESC LIMIT 50";
                $u_list_res = mysqli_query($con, $u_list_q);
                while($u = mysqli_fetch_assoc($u_list_res)){
                    echo "<tr>
                        <td>#{$u['id']}</td>
                        <td>{$u['name']}</td>
                        <td>{$u['email']}</td>
                        <td>{$u['contact']}</td>
                        <td>
                            <a href='admin_dashboard.php?user_id={$u['id']}' onclick=\"showSection('orders');\" class='btn btn-xs' style='background:#ff9800; color:#000; font-weight:bold;'>View Orders</a>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- STOCKS SECTION -->
    <div id="stocksSection" style="display:none;">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-cubes"></i></div>
            <div class="stat-info">
                <?php
                $sq="SELECT COUNT(*) total FROM item WHERE stock_status='Out of Stock'";
                $sr=mysqli_query($con,$sq);
                $sc=mysqli_fetch_assoc($sr);
                ?>
                <h3><?= $sc['total']; ?></h3>
                <p>Out of Stock Items</p>
            </div>
        </div>

        <h3 style="color:#ff9800; margin-bottom:25px; font-family:'Cinzel', serif;">Live Stock Status</h3>
        
        <div class="table-responsive" style="background:rgba(20,20,20,0.6); padding:20px; border-radius:15px; border:1px solid #333;">
            <table class="table table-hover" style="color:#ddd; margin-bottom:0;">
                <thead>
                    <tr style="border-bottom:2px solid #ff9800;">
                        <th style="color:#ff9800; border:none; padding:15px;">ID</th>
                        <th style="color:#ff9800; border:none; padding:15px;">PRODUCT NAME</th>
                        <th style="color:#ff9800; border:none; padding:15px;">CODE</th>
                        <th style="color:#ff9800; border:none; padding:15px;">STATUS</th>
                        <th style="color:#ff9800; border:none; padding:15px;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $s_list_q = "SELECT * FROM item ORDER BY id ASC";
                $s_list_res = mysqli_query($con, $s_list_q);
                while($s = mysqli_fetch_assoc($s_list_res)){
                    $status_color = ($s['stock_status'] == 'In Stock') ? '#4caf50' : '#f44336';
                    $status_bg = ($s['stock_status'] == 'In Stock') ? 'rgba(76, 175, 80, 0.1)' : 'rgba(244, 67, 54, 0.1)';
                    
                    echo "<tr>
                        <td>#{$s['id']}</td>
                        <td>{$s['name']}</td>
                        <td><span style='color:#888;'>{$s['code']}</span></td>
                        <td>
                            <span style='color:{$status_color}; background:{$status_bg}; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:bold; border:1px solid {$status_color}'>
                                {$s['stock_status']}
                            </span>
                        </td>
                        <td>
                            <a href='admin/admin_products.php' class='btn btn-xs' style='background:#ff9800; color:#000; font-weight:bold;'>Update Stock</a>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ORDERS SECTION -->
    <div id="ordersSection">
        
        <form method="get" class="filter-bar">
            <span style="color:#888;"><i class="fa fa-calendar"></i> Filter:</span>
            <input type="date" name="order_date" value="<?= $search_date ?>" title="Filter by Date">
            <input type="text" name="user_id" value="<?= $search_user_id ?>" placeholder="User ID" style="width:80px; margin-left:10px; border-bottom:1px solid #555;" title="Filter by User ID">
            <button type="submit" class="filter-btn">SEARCH</button>
            <?php if($search_date || $search_user_id): ?>
                <a href="admin_dashboard.php" style="color:#ff5722; text-decoration:none; font-size:12px; margin-left:10px;">Clear</a>
            <?php endif; ?>
        </form>

        <?php
        // MAIN ORDER QUERY
        $orders_query = "SELECT orders.*, users.name as user_name, users.contact as user_phone, users.email as user_email 
                         FROM orders 
                         JOIN users ON orders.user_id = users.id ";
        
        $where_clauses = [];
        if(isset($_GET['section']) && $_GET['section'] == 'order_accept'){
            $where_clauses[] = " orders.status = 'Confirmed' ";
        }

        if($search_date != ""){
            $where_clauses[] = " DATE(orders.order_date) = '$search_date' ";
        }
        
        if($search_user_id != ""){
            $where_clauses[] = " orders.user_id = '$search_user_id' ";
        }

        if(count($where_clauses) > 0){
            $orders_query .= " WHERE " . implode(" AND ", $where_clauses);
        }
        
        $orders_query .= " ORDER BY orders.order_date DESC";
        
        $orders_res = mysqli_query($con, $orders_query);
        
        if(mysqli_num_rows($orders_res) == 0):
        ?>
            <div style="text-align:center; padding:80px; color:#555; background:rgba(10,10,10,0.8); border-radius:20px; border:1px dashed #333;">
                <i class="fa fa-box-open" style="font-size:60px; margin-bottom:20px; color:#333;"></i>
                <h3 style="color:#888; font-family:'Cinzel', serif;">No Orders Found</h3>
                <p style="color:#555;">No records match your selected date criteria.</p>
            </div>
        <?php else: ?>
        
        <?php while($order = mysqli_fetch_assoc($orders_res)): 
            $oid = $order['id']; // Auto-increment ID from orders table
            $razor_oid = $order['order_id']; // Razorpay Order ID (string)
            
            // FETCH ITEMS for this order
            // Note: order_items.order_id refers to orders.id (Primary Key)
            $items_q = "SELECT order_items.*, item.name, item.code 
                        FROM order_items 
                        JOIN item ON order_items.item_id = item.id 
                        WHERE order_id = '$oid'";
            $items_res = mysqli_query($con, $items_q);
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="user-info">
                        <h4><?= htmlspecialchars($order['user_name']) ?> <span style="font-size:12px; color:#555;">(#<?= $order['user_id'] ?>)</span></h4>
                        <span><i class="fa fa-phone"></i> <?= $order['user_phone'] ?> | <i class="fa fa-envelope"></i> <?= $order['user_email'] ?></span>
                    </div>
                    <div class="order-meta">
                        <span class="invoice-badge"><?= $order['invoice_no'] ?></span><br>
                        <span style="color:#666; font-size:12px; margin-top:5px; display:inline-block;">
                            <?= date('M d, Y h:i A', strtotime($order['order_date'])) ?>
                        </span><br>
                        <span class="status-label badge-<?= strtolower($order['status']) ?>">
                            <?= $order['status'] ?>
                        </span>
                    </div>
                </div>

                <div class="order-body">
                    <?php if(mysqli_num_rows($items_res) > 0): ?>
                    <table class="item-table">
                        <thead>
                            <tr>
                                <th width="50%">CRACKER NAME</th>
                                <th width="15%">PRICE</th>
                                <th width="10%">QTY</th>
                                <th width="25%" style="text-align:right; color:#888;">SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = mysqli_fetch_assoc($items_res)): ?>
                            <tr>
                                <td>
                                    <span style="color:#ff9800; font-size:11px;"><?= $item['code'] ?></span><br>
                                    <span style="color:#eee; font-weight:500; font-size:15px;"><?= $item['name'] ?></span>
                                </td>
                                <td class="price">₹<?= $item['price'] ?></td>
                                <td style="color:#aaa;">x <?= $item['quantity'] ?></td>
                                <td style="text-align:right; color:#fff; font-weight:600;">₹<?= number_format($item['price'] * $item['quantity']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <p style="color:#ff5722; text-align:center; padding:20px; border:1px dashed #333; border-radius:10px;">
                            <i class="fa fa-exclamation-triangle"></i> No items found for this order. 
                            <br><small style="color:#666;">(Order ID: #<?= $oid ?>)</small>
                        </p>
                    <?php endif; ?>

                    <!-- ORDER ACTIONS (Accept/Reject) -->
                    <?php if($order['status'] == 'Confirmed' || $order['status'] == 'Pending'): ?>
                    <div class="order-actions">
                        <form action="admin_order_process.php" method="POST">
                            <input type="hidden" name="order_id" value="<?= $oid ?>">
                            
                            <?php if($order['total_amount'] >= 500): ?>
                                <div class="date-input-group">
                                    <div>
                                        <label>SHIPPING DATE</label>
                                        <input type="date" name="shipping_date" required min="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div>
                                        <label>DELIVERY DATE</label>
                                        <input type="date" name="delivery_date" required min="<?= date('Y-m-d') ?>">
                                    </div>
                                </div>
                                <button type="submit" name="action" value="accept" class="btn btn-success btn-sm" style="font-weight:bold; letter-spacing:1px;">
                                    <i class="fa fa-check"></i> ACCEPT ORDER
                                </button>
                            <?php else: ?>
                                <div style="color: #ff5722; font-size: 12px; margin-bottom: 10px;">
                                    <i class="fa fa-info-circle"></i> Amount below ₹500. Only rejection is allowed.
                                </div>
                            <?php endif; ?>

                            <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm" style="font-weight:bold; letter-spacing:1px; margin-left:5px;" onclick="return confirm('Are you sure you want to REJECT this order?')">
                                <i class="fa fa-times"></i> REJECT
                            </button>
                        </form>
                    </div>
                    <?php elseif($order['status'] == 'Accepted'): ?>
                        <div class="order-actions" style="border-color: #28a745; color: #28a745; font-size: 12px;">
                            <i class="fa fa-truck"></i> <strong>Shipping:</strong> <?= date('d M Y', strtotime($order['shipping_date'])) ?> 
                            | <i class="fa fa-home"></i> <strong>Delivery:</strong> <?= date('d M Y', strtotime($order['delivery_date'])) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="order-footer">
                    <div>
                        <span class="total-label">Payment Mode</span><br>
                        <span style="color:#fff; font-weight:600; text-transform:uppercase;"><?= $order['payment_mode'] ?></span>
                        <?php if($order['payment_mode']=='Online'): ?>
                            <span style="font-size:11px; color:#888; display:block; margin-top:2px;">
                                <i class="fa fa-credit-card"></i> <?= substr($order['payment_id'],0,15) ?>...
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="text-align:right;">
                        <span class="total-label">Grand Total Bill</span><br>
                        <span class="total-amount">₹ <?= number_format($order['total_amount']) ?></span>
                        <br>
                        <a href="bill.php?id=<?= $oid ?>" target="_blank" style="background:#28a745; color:#fff; padding:5px 15px; border-radius:4px; font-size:12px; display:inline-block; margin-top:5px; text-decoration:none;">
                            <i class="fa fa-file-invoice"></i> View Bill
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        
        <?php endif; ?>

    </div>

</div>

<script>
function showSection(id) {
    document.getElementById('ordersSection').style.display = (id === 'orders' || id === 'order_accept') ? 'block' : 'none';
    document.getElementById('usersSection').style.display = (id === 'users') ? 'block' : 'none';
    document.getElementById('stocksSection').style.display = (id === 'stocks') ? 'block' : 'none';
    
    // If order_accept, we might want to refresh with a query param or just filter client-side.
    // Given the PHP structure, a redirect with a param is cleaner for "Order Accept".
    if(id === 'order_accept' && !window.location.search.includes('section=order_accept')){
        window.location.href = 'admin_dashboard.php?section=order_accept';
        return;
    }
    if(id === 'orders' && window.location.search.includes('section=order_accept')){
        window.location.href = 'admin_dashboard.php';
        return;
    }

    // Update active class
    var links = document.querySelectorAll('.nav-link');
    links.forEach(function(el) { el.classList.remove('active'); });
    
    if(id === 'orders') links[0].classList.add('active');
    if(id === 'order_accept') links[1].classList.add('active');
    if(id === 'users') links[2].classList.add('active');
    if(id === 'stocks') links[3].classList.add('active');
}

// Auto-switch to sections
<?php if(isset($_GET['section']) && $_GET['section'] == 'order_accept'): ?>
    showSection('order_accept');
<?php elseif($search_user_id): ?>
    showSection('orders');
<?php endif; ?>
</script>

</body>
</html>
