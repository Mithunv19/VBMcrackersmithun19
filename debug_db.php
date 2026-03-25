<?php
header("Content-Type: text/plain");
require("includes/common.php");

echo "Database Inspector\n";
echo "==================\n";

function describeTable($con, $table) {
    echo "\nTable: $table\n";
    $result = mysqli_query($con, "DESCRIBE $table");
    if (!$result) {
        echo "Error: " . mysqli_error($con) . "\n";
        return;
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " | " . $row['Type'] . "\n";
    }
}

echo "Tables in DB:\n";
$res = mysqli_query($con, "SHOW TABLES");
if($res) {
    while($r = mysqli_fetch_row($res)) echo "- $r[0]\n";
} else {
    echo "Failed to show tables: " . mysqli_error($con) . "\n";
}

describeTable($con, "orders");
describeTable($con, "order_items");
describeTable($con, "item");
?>
