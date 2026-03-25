<?php
require("includes/common.php");

// already logged in user redirect
if (isset($_SESSION['email'])) {
    header("location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | VBM RASI Crackers Store</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="crackerstore.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">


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

        .signup-container {
            margin-top: 40px;
            margin-bottom: 60px;
        }

        .signup-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .signup-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5em;
            color: #d4af37; /* Gold */
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
            margin: 0;
            letter-spacing: 1px;
        }
        
        .signup-header p {
            color: #e0e0e0;
            font-size: 1.2em;
            font-weight: 300;
            margin-top: 10px;
        }

        .signup-box {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            border: 1px solid rgba(255,255,255,0.15);
            position: relative;
            overflow: hidden;
        }

        /* Shine effect on box */
        .signup-box::before {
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
        .signup-box:hover::before {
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
            position: relative;
            overflow: hidden;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
            background: linear-gradient(135deg, #eac14d, #d4af37);
        }

        .login-link {
            color: #d4af37;
            font-weight: bold;
            text-decoration: none;
            position: relative;
            transition: 0.3s;
        }
        
        .login-link::after {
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
        .login-link:hover::after {
            width: 100%;
            left: 0;
            background: #fff;
        }
        .login-link:hover {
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

<body>

<?php include "includes/header.php"; ?>

<div class="container signup-container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            
            <div class="signup-header">
                <h2>Join the Legacy</h2>
                <p>Exclusive access to premium celebrations</p>
            </div>

            <div class="signup-box">
                <div class="secure-badge">
                    <i class="fa fa-lock"></i> Secure 256-bit Encryption Registration
                </div>

                <form action="signup_script.php" method="POST" autocomplete="off">
                    
                    <!-- Dummy inputs for security -->
                    <input type="text" style="display:none">
                    <input type="password" style="display:none">

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                        <input type="text" class="form-control" name="name" placeholder="Full Name" required>
                    </div>

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                        <input type="email" class="form-control" name="signup_email" placeholder="Email Address" required>
                    </div>

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input type="password" class="form-control" name="signup_password" placeholder="Password (min 6 chars)" pattern=".{6,}" required autocomplete="new-password">
                    </div>

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                        <input type="text" class="form-control" name="contact" placeholder="Mobile Number (10 digits)" maxlength="10" required>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-building"></i></span>
                                <input type="text" class="form-control" name="city" placeholder="City" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
                                <input type="text" class="form-control" name="address" placeholder="Address" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold">
                        Create Account <i class="fa fa-arrow-right" style="margin-left: 10px;"></i>
                    </button>

                    <hr class="divider">

                    <p class="text-center" style="font-size: 15px; color: #ddd;">
                        Already a member? 
                        <a href="login.php" class="login-link">Login Here</a>
                    </p>

                </form>
            </div>

        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

</body>
</html>
