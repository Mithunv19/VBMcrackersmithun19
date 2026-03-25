<?php
require("includes/common.php");

/* already logged in user redirect */
if (isset($_SESSION['email']) && $_SESSION['email'] != '') {
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login |  VBM RASI Crackers Store</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <style>
        body {
            background: linear-gradient(rgba(15, 12, 41, 0.8), rgba(48, 43, 99, 0.8)), url(images/indback.png);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding-top: 70px;
            font-family: 'Lato', sans-serif;
            min-height: 100vh;
        }

        .login-container {
            margin-top: 60px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5em;
            color: #d4af37; /* Gold */
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
            margin: 0;
            letter-spacing: 1px;
        }
        
        .login-header p {
            color: #e0e0e0;
            font-size: 1.2em;
            font-weight: 300;
            margin-top: 10px;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            border: 1px solid rgba(255,255,255,0.15);
            position: relative;
            overflow: hidden;
            max-width: 500px;
            margin: 0 auto;
        }

        /* Shine effect */
        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: 0.5s;
            pointer-events: none;
        }
        .login-box:hover::before {
            left: 100%;
            transition: 0.8s;
        }

        /* Input Group Styling */
        .input-group {
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        .input-group-addon {
            background-color: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255,255,255,0.1);
            border-right: none;
            color: #d4af37;
            min-width: 50px;
            font-size: 18px;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255,255,255,0.1);
            height: 50px;
            font-size: 16px;
            color: #fff;
            transition: all 0.3s;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #ccc;
            font-weight: 300;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #d4af37;
            box-shadow: none;
            color: #d4af37;
        }
        
        /* Highlight icon when input focused */
        .input-group:focus-within .input-group-addon {
            background-color: #d4af37;
            color: #000;
            border-color: #d4af37;
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: #fff;
            font-weight: 700;
            border: none;
            height: 50px;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            margin-top: 15px;
            width: 100%;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
            background: linear-gradient(135deg, #eac14d, #d4af37);
        }

        .register-link {
            color: #d4af37;
            font-weight: bold;
            text-decoration: none;
            position: relative;
            transition: 0.3s;
        }
        
        .register-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            display: block;
            margin-top: 5px;
            right: 0;
            background: #d4af37;
            transition: width 0.3s ease;
        }
        .register-link:hover::after {
            width: 100%;
            left: 0;
            background: #fff;
        }
        .register-link:hover {
            color: #fff;
            text-decoration: none;
        }

        .divider {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin: 30px 0;
        }
        
        /* Secure badge */
        .secure-badge {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-bottom: 20px;
        }
        .secure-badge i { color: #2ecc71; margin-right: 5px; }

    </style>
</head>

<body onload="clearAutoFill()">

<?php include "includes/header.php"; ?>

<div class="container login-container">
    <div class="row">
        <div class="col-md-12">
            
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Login to access your premium account</p>
            </div>

            <div class="login-box">
                
                <div class="secure-badge">
                    <i class="fa fa-lock"></i> Secure Login Session
                </div>

                <!-- ERROR MESSAGE -->
                <?php
                if (isset($_GET['error'])) {
                    echo "<div class='alert alert-danger text-center' style='background:rgba(255,0,0,0.3); border:1px solid red; color:#fff;'> <i class='fa fa-exclamation-circle'></i> ".$_GET['error']."</div>";
                }
                ?>

                <form action="login_submit.php" method="post" autocomplete="off">

                    <!-- Dummy inputs for browser confuse -->
                    <input type="text" style="display:none">
                    <input type="password" style="display:none">

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                        <input type="email" id="login_email" name="login_email" class="form-control" placeholder="Enter registered email" required autocomplete="off">
                    </div>

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input type="password" id="login_password" name="login_password" class="form-control" placeholder="Enter password" required autocomplete="off">
                    </div>

                    <button type="submit" class="btn btn-gold">
                        Login Now <i class="fa fa-sign-in" style="margin-left: 10px;"></i>
                    </button>

                </form>

                <hr class="divider">

                <p class="text-center" style="font-size: 15px; color: #ddd;">
                    New to VBM RASI Crackers?
                    <a href="signup.php" class="register-link">
                        Register here
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<!-- 🔥 FINAL FIX -->
<script>
function clearAutoFill() {
    setTimeout(function () {
        document.getElementById("login_email").value = "";
        document.getElementById("login_password").value = "";
    }, 50);
}
</script>

</body>
</html>
