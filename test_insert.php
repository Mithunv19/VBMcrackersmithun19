<?php
require "includes/common.php";

echo "<h2>Testing Manual Insert...</h2>";

$name = "Test User " . time();
$email = "test" . time() . "@example.com";
$password = md5("password");
$contact = "9876543210";
$city = "Test City";
$address = "Test Address";

$sql = "INSERT INTO users (name, email, password, contact, city, address) 
        VALUES ('$name', '$email', '$password', '$contact', '$city', '$address')";

if (mysqli_query($con, $sql)) {
    $inserted_id = mysqli_insert_id($con);
    echo "✅ Successfully inserted into 'users'. ID: $inserted_id <br>";
} else {
    echo "❌ Error inserting into 'users': " . mysqli_error($con) . "<br>";
}

// Test admin insert
$sql_admin = "INSERT INTO admins (name, email, password) 
              VALUES ('Admin Test', 'admin" . time() . "@example.com', '$password')";

if (mysqli_query($con, $sql_admin)) {
    echo "✅ Successfully inserted into 'admins'.<br>";
} else {
    echo "❌ Error inserting into 'admins': " . mysqli_error($con) . "<br>";
}

// Test contact query insert
$sql_query = "INSERT INTO contact_queries (name, email, phone, message) 
              VALUES ('Querry Test', 'query" . time() . "@example.com', '1234567890', 'Test message')";

if (mysqli_query($con, $sql_query)) {
    echo "✅ Successfully inserted into 'contact_queries'.<br>";
} else {
    echo "❌ Error inserting into 'contact_queries': " . mysqli_error($con) . "<br>";
}

echo "<hr><h3>Checking if data exists now...</h3>";
$res = mysqli_query($con, "SELECT * FROM users WHERE email = '$email'");
if (mysqli_num_rows($res) > 0) {
    echo "✅ Verified: New user found in DB.<br>";
} else {
    echo "❌ Verified: New user NOT found in DB!<br>";
}
?>
