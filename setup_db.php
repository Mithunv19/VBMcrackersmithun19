<?php
require("includes/common.php");

echo "<h2>Fixing Database Schema...</h2>";

// 1. Create order_items table
$sql1 = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    item_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price INT(11) NOT NULL
)";

if (mysqli_query($con, $sql1)) {
    echo "✅ Table 'order_items' created or already exists.<br>";
} else {
    echo "❌ Error creating 'order_items': " . mysqli_error($con) . "<br>";
}

// 2. Add 'status' column to orders if missing
$checkCol = mysqli_query($con, "SHOW COLUMNS FROM orders LIKE 'status'");
if (mysqli_num_rows($checkCol) == 0) {
    if (mysqli_query($con, "ALTER TABLE orders ADD COLUMN status VARCHAR(50) DEFAULT 'Pending'")) {
        echo "✅ Column 'status' added to 'orders'.<br>";
    } else {
        echo "❌ Error adding 'status': " . mysqli_error($con) . "<br>";
    }
} else {
    echo "ℹ️ Column 'status' already exists in 'orders'.<br>";
}

// 3. Add 'order_id' column to orders if missing (for standardization)
$checkCol2 = mysqli_query($con, "SHOW COLUMNS FROM orders LIKE 'order_id'");
if (mysqli_num_rows($checkCol2) == 0) {
    if (mysqli_query($con, "ALTER TABLE orders ADD COLUMN order_id VARCHAR(100)")) {
        echo "✅ Column 'order_id' added to 'orders'.<br>";
    } else {
        echo "❌ Error adding 'order_id': " . mysqli_error($con) . "<br>";
    }
} else {
    echo "ℹ️ Column 'order_id' already exists in 'orders'.<br>";
}

echo "<hr><h3>Done. Return to <a href='payment.php'>Payment Page</a></h3>";
?>
