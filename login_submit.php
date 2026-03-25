<?php
require("includes/common.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data (UPDATED names)
    $email = mysqli_real_escape_string($con, $_POST['login_email']);
    $password = mysqli_real_escape_string($con, $_POST['login_password']);

    // Encrypt password
    $password = md5($password);

    // Query
    $query = "SELECT id, email, name 
              FROM users 
              WHERE email = '$email' 
              AND password = '$password'";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) == 0) {

        // Error message
        $error = "Enter correct Email and Password";

        header("Location: login.php?error=" . urlencode($error));
        exit();

    } else {

        $row = mysqli_fetch_assoc($result);

        // Set session
        $_SESSION['email']    = $row['email'];
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['user_name'] = $row['name'];

        header("Location: products.php");
        exit();
    }
}
?>
