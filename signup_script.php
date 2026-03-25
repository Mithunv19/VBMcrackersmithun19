<?php
require("includes/common.php");

/* =========================
   1. Allow only POST access
   ========================= */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: signup.php");
    exit;
}

/* =========================
   2. Get & sanitize inputs
   ========================= */
$name     = mysqli_real_escape_string($con, trim($_POST['name'] ?? ''));
$email    = mysqli_real_escape_string($con, trim($_POST['signup_email'] ?? ''));
$password = trim($_POST['signup_password'] ?? '');
$contact  = mysqli_real_escape_string($con, trim($_POST['contact'] ?? ''));
$city     = mysqli_real_escape_string($con, trim($_POST['city'] ?? ''));
$address  = mysqli_real_escape_string($con, trim($_POST['address'] ?? ''));

/* =========================
   3. Basic empty validation
   ========================= */
if ($name=='' || $email=='' || $password=='' || $contact=='' || $city=='' || $address=='') {
    echo "All fields are required";
    exit;
}

/* =========================
   4. Regex validation
   ========================= */
$regex_num   = "/^[6-9][0-9]{9}$/";
$regex_email = "/^[a-z0-9.%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i";

if (!preg_match($regex_num, $contact)) {
    echo "Invalid phone number";
    exit;
}

if (!preg_match($regex_email, $email)) {
    echo "Invalid email address";
    exit;
}

/* =========================
   5. Check email existence
   ========================= */
$check_query  = "SELECT id FROM users WHERE email='$email' LIMIT 1";
$check_result = mysqli_query($con, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    echo "Email already exists";
    exit;
}

/* =========================
   6. Password hashing
   ========================= */
$password = md5(mysqli_real_escape_string($con, $password));

/* =========================
   7. Insert user data
   ========================= */
$insert_query = "
    INSERT INTO users (name, email, password, contact, city, address)
    VALUES ('$name', '$email', '$password', '$contact', '$city', '$address')
";

$insert_result = mysqli_query($con, $insert_query);

if (!$insert_result) {
    die("Database error: " . mysqli_error($con));
}

$user_id = mysqli_insert_id($con);

if ($user_id > 0) {
    /* =========================
       8. Login user & redirect
       ========================= */
    $_SESSION['email']     = $email;
    $_SESSION['user_id']   = $user_id;
    $_SESSION['user_name'] = $name;

    header("location: products.php");
    exit;
} else {
    die("Error: No ID was generated for the new user record.");
}
?>
