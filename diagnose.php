<?php
require "includes/common.php";

$tables = ['users', 'admins', 'contact_queries', 'item', 'items', 'cart_items', 'users_items', 'orders', 'order_items', 'payments'];

foreach ($tables as $table) {
    echo "<h3>Structure of table: $table</h3>";
    $res = mysqli_query($con, "DESCRIBE $table");
    if ($res) {
        echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr><td>" . implode("</td><td>", $row) . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "Error describing $table: " . mysqli_error($con) . "<br>";
        continue;
    }

    echo "<h4>Sample Data (Latest 3 records):</h4>";
    $data_res = mysqli_query($con, "SELECT * FROM $table ORDER BY id DESC LIMIT 3");
    if ($data_res) {
        echo "<pre>";
        while ($data_row = mysqli_fetch_assoc($data_res)) {
            print_r($data_row);
        }
        echo "</pre>";
    } else {
        echo "Error fetching data from $table: " . mysqli_error($con) . "<br>";
    }
    echo "<hr>";
}
?>
