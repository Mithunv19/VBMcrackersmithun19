<?php
require "includes/common.php";
$res = mysqli_query($con, "DESCRIBE New");
if ($res) {
    echo "<h3>Structure of table: New</h3><table border='1'>";
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr><td>" . implode("</td><td>", $row) . "</td></tr>";
    }
    echo "</table>";
    
    $data = mysqli_query($con, "SELECT * FROM New LIMIT 5");
    if ($data) {
        echo "<h4>Sample Data:</h4><pre>";
        while($drow = mysqli_fetch_assoc($data)) print_r($drow);
        echo "</pre>";
    }
} else {
    echo "Table 'New' does not exist or error: " . mysqli_error($con);
}
?>
