<?php
require "includes/common.php";

$tables = [];
$res = mysqli_query($con, "SHOW TABLES");
while($row = mysqli_fetch_row($res)){
    $tables[] = $row[0];
}

echo "Tables: " . implode(", ", $tables) . "\n";

if(in_array("contact_queries", $tables)){
    echo "[EXISTS] contact_queries\n";
    $res = mysqli_query($con, "DESCRIBE contact_queries");
    while($row = mysqli_fetch_assoc($res)){
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "[MISSING] contact_queries";
}
?>
