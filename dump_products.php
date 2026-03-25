<?php
require("includes/common.php");
$query = "SELECT id, code, name, image FROM item";
$result = mysqli_query($con, $query);
echo "ID | Code | Name | Image\n";
echo "---|------|------|------\n";
while($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " | " . $row['code'] . " | " . $row['name'] . " | " . $row['image'] . "\n";
}
?>
