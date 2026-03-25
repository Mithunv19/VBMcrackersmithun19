<?php
require("includes/common.php");

if (isset($_SESSION['admin_id'])) {
    header("location: admin_dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['signup'])) {

    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5($_POST['password']);

    // STEP 1: Check email already exists
    $check_query = "SELECT id FROM admins WHERE email = '$email'";
    $check_result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Email already exists
        $error = "This email is already registered!";
    } else {
        // STEP 2: Insert new admin
        $insert_query = "
        INSERT INTO admins (name, email, password)
        VALUES ('$name', '$email', '$password')
        ";
        $insert_result = mysqli_query($con, $insert_query);

        if ($insert_result) {
            header("location: admin_login.php");
            exit;
        } else {
            $error = "❌ Database error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Signup | Crackers Store</title>

    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <style>
        body{
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .signup-card{
            background:#fff;
            padding:30px;
            border-radius:8px;
            width:100%;
            max-width:420px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .signup-card h2{
            text-align:center;
            margin-bottom:25px;
            color:#333;
        }

        .form-control{
            height:45px;
            font-size:15px;
        }

        .btn-primary{
            width:100%;
            height:45px;
            font-size:16px;
            margin-top:10px;
        }

        .error-msg{
            color:red;
            text-align:center;
            margin-bottom:10px;
        }

        .signup-footer{
            text-align:center;
            margin-top:15px;
        }
    </style>
</head>

<body>

<div class="signup-card">
    <h2>Admin Signup</h2>

    <?php if ($error != "") { ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post">
        <div class="form-group">
            <input class="form-control"
                   name="name"
                   placeholder="Full Name"
                   required>
        </div>

        <div class="form-group">
            <input class="form-control"
                   type="email"
                   name="email"
                   placeholder="Email Address"
                   required>
        </div>

        <div class="form-group">
            <input class="form-control"
                   type="password"
                   name="password"
                   placeholder="Password"
                   required>
        </div>

        <button name="signup" class="btn btn-primary">
            Create Admin Account
        </button>
    </form>

    <div class="signup-footer">
        <p>Already an admin?
            <a href="admin_login.php">Login here</a>
        </p>
    </div>
</div>

</body>
</html>
