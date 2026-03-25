<?php
require "includes/common.php";

$sql = "CREATE TABLE IF NOT EXISTS contact_queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if(mysqli_query($con, $sql)){
    echo "<h1>Table contact_queries created successfully!</h1>";
} else {
    echo "Error: ".mysqli_error($con);
}
?>
