<?php 
require("admin_auth.php");

// 1. Summary Statistics
// Total Revenue (Only Accepted Orders)
$rev_q = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Accepted'";
$rev_res = mysqli_query($con, $rev_q);
$total_revenue = mysqli_fetch_assoc($rev_res)['total'] ?? 0;

// Total Orders (Accepted)
$ord_q = "SELECT COUNT(*) as total FROM orders WHERE status = 'Accepted'";
$ord_res = mysqli_query($con, $ord_q);
$total_orders = mysqli_fetch_assoc($ord_res)['total'] ?? 0;

// Total Items Sold (Accepted)
$items_sold_q = "SELECT SUM(quantity) as total FROM order_items 
                 JOIN orders ON order_items.order_id = orders.id 
                 WHERE orders.status = 'Accepted'";
$items_sold_res = mysqli_query($con, $items_sold_q);
$total_items_sold = mysqli_fetch_assoc($items_sold_res)['total'] ?? 0;

// 2. Data for Charts
// Top 5 Products by Quantity
$top_qty_q = "SELECT item.name, SUM(order_items.quantity) as total_qty 
              FROM order_items 
              JOIN item ON order_items.item_id = item.id 
              JOIN orders ON order_items.order_id = orders.id 
              WHERE orders.status = 'Accepted' 
              GROUP BY item.id 
              ORDER BY total_qty DESC LIMIT 5";
$top_qty_res = mysqli_query($con, $top_qty_q);
$pie_labels = [];
$pie_series = [];
while($row = mysqli_fetch_assoc($top_qty_res)) {
    $pie_labels[] = $row['name'];
    $pie_series[] = (int)$row['total_qty'];
}

// Top 5 Products by Revenue
$top_rev_q = "SELECT item.name, SUM(order_items.quantity * order_items.price) as total_rev 
              FROM order_items 
              JOIN item ON order_items.item_id = item.id 
              JOIN orders ON order_items.order_id = orders.id 
              WHERE orders.status = 'Accepted' 
              GROUP BY item.id 
              ORDER BY total_rev DESC LIMIT 5";
$top_rev_res = mysqli_query($con, $top_rev_q);
$donut_labels = [];
$donut_series = [];
while($row = mysqli_fetch_assoc($top_rev_res)) {
    $donut_labels[] = $row['name'];
    $donut_series[] = (int)$row['total_rev'];
}

// Sales Performance (Last 30 Days)
$performance_q = "SELECT DATE(order_date) as date, SUM(total_amount) as daily_total 
                  FROM orders 
                  WHERE status = 'Accepted' AND order_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) 
                  GROUP BY DATE(order_date) 
                  ORDER BY date ASC";
$performance_res = mysqli_query($con, $performance_q);
$area_dates = [];
$area_series = [];
while($row = mysqli_fetch_assoc($performance_res)) {
    $area_dates[] = date('M d', strtotime($row['date']));
    $area_series[] = (int)$row['daily_total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Analytics | Royal Admin</title>
    
    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- ApexCharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        * { font-family: 'Montserrat', sans-serif; box-sizing: border-box; }
        body { margin: 0; background: #050505; color: #fff; overflow-x: hidden; }

        .supreme-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            background: radial-gradient(circle at center, #1a0b00 0%, #000 70%);
            z-index: -1;
        }

        /* SIDEBAR (Match existing dashboard) */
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
        }

        .nav-link:hover, .nav-link.active {
            background: linear-gradient(90deg, #331a00, transparent);
            color: #ff9800;
            border-color: #ff5722;
            box-shadow: 0 0 15px rgba(255, 87, 34, 0.2);
            text-decoration: none;
        }
        .nav-link i { font-size: 18px; width: 20px; text-align: center; }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .page-title h2 {
            font-family: 'Cinzel', serif;
            margin: 0;
            color: #fff;
            font-size: 32px;
            text-shadow: 0 0 15px rgba(255, 152, 0, 0.3);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(145deg, #111, #0a0a0a);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid #331a00;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
            animation: fadeInScale 0.6s ease-out;
        }
        .stat-card:hover { 
            transform: translateY(-5px); 
            border-color: #ff9800;
            box-shadow: 0 15px 30px rgba(255, 152, 0, 0.1);
        }

        .stat-icon {
            width: 65px; height: 65px;
            background: rgba(255, 152, 0, 0.1);
            color: #ff9800;
            border-radius: 15px;
            display: flex; justify-content: center; align-items: center;
            font-size: 28px;
            border: 1px solid rgba(255, 152, 0, 0.2);
        }

        .stat-info h3 { margin: 0; font-size: 32px; color: #fff; font-weight: 800; }
        .stat-info p { margin: 0; color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }

        /* CHART GRID */
        .chart-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .chart-card {
            background: rgba(10, 10, 10, 0.8);
            border-radius: 20px;
            border: 1px solid #222;
            padding: 25px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            animation: slideUp 0.8s ease-out;
        }

        .chart-card h4 {
            font-family: 'Cinzel', serif;
            color: #ff9800;
            margin-bottom: 25px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ANIMATIONS */
        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .chart-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 30px 10px; }
            .sidebar .brand-title, .sidebar .nav-link span { display: none; }
            .sidebar .nav-link { justify-content: center; }
            .main-content { margin-left: 80px; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="supreme-bg"></div>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand-title">🎆 ROYAL ADMIN</div>
    
    <a href="admin_dashboard.php" class="nav-link">
        <i class="fa fa-fire"></i> <span>Orders</span>
    </a>
    <a href="admin_dashboard.php?section=order_accept" class="nav-link">
        <i class="fa fa-check-circle"></i> <span>Order Accept</span>
    </a>
    <a href="sales_analytics.php" class="nav-link active">
        <i class="fa fa-chart-pie"></i> <span>Sales Analytics</span>
    </a>
    <a href="admin/admin_products.php" class="nav-link">
        <i class="fa fa-box"></i> <span>Products</span>
    </a>
    <a href="index.php" target="_blank" class="nav-link">
        <i class="fa fa-globe"></i> <span>View Site</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="header-bar">
        <div class="page-title">
            <h2>SALES ANALYSIS</h2>
            <p style="color:#666; margin-top:5px;">Real-time performance metrics</p>
        </div>
        <a href="admin_dashboard.php" class="btn" style="background:rgba(255,255,255,0.05); color:#fff; border:1px solid #333; border-radius:30px; padding:10px 20px;">
            <i class="fa fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="summary-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-indian-rupee-sign"></i></div>
            <div class="stat-info">
                <h3>₹<?= number_format($total_revenue) ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-shopping-bag"></i></div>
            <div class="stat-info">
                <h3><?= number_format($total_orders) ?></h3>
                <p>Orders Completed</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa fa-box-open"></i></div>
            <div class="stat-info">
                <h3><?= number_format($total_items_sold) ?></h3>
                <p>Crackers Sold (Qty)</p>
            </div>
        </div>
    </div>

    <!-- MAIN CHARTS -->
    <div class="chart-row">
        <!-- Sales Performance (Area) -->
        <div class="chart-card">
            <h4><i class="fa fa-trend-up"></i> Sales Performance (Last 30 Days)</h4>
            <div id="performance_chart"></div>
        </div>

        <!-- Top Selling (Donut) -->
        <div class="chart-card">
            <h4><i class="fa fa-star"></i> Revenue Share</h4>
            <div id="revenue_share_chart"></div>
        </div>
    </div>

    <div class="chart-row" style="grid-template-columns: 1fr 1fr;">
        <!-- Top Products (Pie) -->
        <div class="chart-card">
            <h4><i class="fa fa-trophy"></i> Best Selling Products (Qty)</h4>
            <div id="top_qty_chart"></div>
        </div>

        <!-- Placeholder for detailed data table or another chart -->
        <div class="chart-card">
            <h4><i class="fa fa-info-circle"></i> Insight of the Day</h4>
            <div style="padding:40px 20px; text-align:center;">
                <p style="color:#888; font-size:16px;">
                    "Most sales are happening on weekends. Consider running special promotions on Fridays to boost weekend revenue even further!"
                </p>
                <div style="margin-top:20px; color:#ff9800; font-size:40px;">
                    <i class="fa fa-lightbulb"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ApexCharts Configurations
    
    // 1. Sales Performance Chart (Area)
    var performanceOptions = {
        series: [{
            name: 'Daily Revenue',
            data: <?= json_encode($area_series) ?>
        }],
        chart: {
            type: 'area',
            height: 350,
            foreColor: '#888',
            toolbar: { show: false }
        },
        colors: ['#ff9800'],
        stroke: { curve: 'smooth', width: 3 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        xaxis: {
            categories: <?= json_encode($area_dates) ?>,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        grid: { borderColor: '#222' },
        tooltip: { theme: 'dark' }
    };
    new ApexCharts(document.querySelector("#performance_chart"), performanceOptions).render();

    // 2. Revenue Share Donut
    var donutOptions = {
        series: <?= json_encode($donut_series) ?>,
        labels: <?= json_encode($donut_labels) ?>,
        chart: {
            type: 'donut',
            height: 350,
            foreColor: '#888'
        },
        colors: ['#ff9800', '#ff5722', '#ffc107', '#4caf50', '#2196f3'],
        legend: { position: 'bottom' },
        stroke: { show: false },
        tooltip: { theme: 'dark' },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'TOTAL',
                            color: '#fff'
                        }
                    }
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#revenue_share_chart"), donutOptions).render();

    // 3. Top Qty Pie
    var pieOptions = {
        series: <?= json_encode($pie_series) ?>,
        labels: <?= json_encode($pie_labels) ?>,
        chart: {
            type: 'pie',
            height: 350,
            foreColor: '#888'
        },
        colors: ['#ff9800', '#f44336', '#9c27b0', '#673ab7', '#3f51b5'],
        legend: { position: 'bottom' },
        stroke: { width: 1, colors: ['#111'] },
        tooltip: { theme: 'dark' }
    };
    new ApexCharts(document.querySelector("#top_qty_chart"), pieOptions).render();

</script>

</body>
</html>
