<?php
require "includes/common.php";

echo "--- TABLE STRUCTURE (item) ---\n";
$res = mysqli_query($con, "DESCRIBE item");
while($row = mysqli_fetch_assoc($res)) {
    echo "Field: {$row['Field']} | Type: {$row['Type']} | Null: {$row['Null']}\n";
}

echo "\n--- SAMPLE DATA (id ASC - OLD) ---\n";
$res = mysqli_query($con, "SELECT id, code, name, mrp, price, stock_status FROM item ORDER BY id ASC LIMIT 5");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
