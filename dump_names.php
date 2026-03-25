<?php
require "includes/common.php";
$res = mysqli_query($con, "SELECT code, name FROM item");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['code'] . " | " . $row['name'] . "\n";
}
?>
