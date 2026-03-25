<?php
require "includes/common.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $subject = mysqli_real_escape_string($con, $_POST['subject'] ?? '');
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $sql = "INSERT INTO contact_queries (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";
    // Note: The table contact_queries in the DB doesn't have a 'subject' column based on my 'diagnose.php' output.
    // So I will keep the INSERT as is but ensure we don't crash and maybe suggest adding it later if needed.
    
    if (mysqli_query($con, $sql)) {
        $msg = "✅ Thanks! Your message has been successfully saved in our database.";
    } else {
        $msg = "❌ Error saving to database: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Contact Us | VBM RASI Crackers</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background: #0f1217;
        color: #fff;
        padding-top: 50px;
    }
    .contact-section {
        padding: 50px 0;
        background: linear-gradient(135deg, #1a1d24 0%, #0f1217 100%);
    }
    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    .section-title h2 {
        font-weight: 800;
        color: #ff5722;
        font-size: 40px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .section-title p {
        color: #aaa;
        font-size: 16px;
    }
    .contact-form {
        background: #232730;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.05);
    }
    .form-control {
        background: #14161b;
        border: 1px solid #333;
        color: #fff;
        height: 50px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 16px;
    }
    .form-control:focus {
        border-color: #ff5722;
        box-shadow: none;
    }
    textarea.form-control {
        height: 150px;
        resize: none;
    }
    .btn-submit {
        background: linear-gradient(45deg, #ff5722, #ff9800);
        color: #fff;
        font-weight: bold;
        padding: 15px 30px;
        border: none;
        border-radius: 50px;
        width: 100%;
        font-size: 18px;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(255, 87, 34, 0.4);
    }
    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 87, 34, 0.6);
    }
    .contact-info {
        padding: 20px;
    }
    .info-box {
        display: flex;
        align-items: center;
        margin-bottom: 40px;
        padding: 20px;
        background: #232730;
        border-radius: 12px;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.05);
    }
    .info-box:hover {
        transform: translateX(10px);
        border-color: #ff5722;
    }
    .info-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 87, 34, 0.1);
        color: #ff5722;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        border-radius: 50%;
        margin-right: 20px;
    }
    .info-content h4 {
        margin: 0 0 5px;
        font-weight: 700;
        font-size: 18px;
    }
    .info-content p {
        margin: 0;
        color: #bbb;
        font-size: 14px;
    }
    .alert-success {
        background: #4caf50;
        color: #fff;
        border: none;
        border-radius: 8px;
    }
</style>
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="contact-section">
    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div class="row">
            <div class="col-md-5">
                <div class="contact-info">
                    <div class="info-box">
                        <div class="info-icon"><i class="fa fa-map-marker"></i></div>
                        <div class="info-content">
                            <h4>Address</h4>
                            <p>Sathya Towers, Theni main road, Nagamalai puthukotttai, Madurai- 625019</p>
                        </div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon"><i class="fa fa-phone"></i></div>
                        <div class="info-content">
                            <h4>Phone</h4>
                            <p>0452- 2458937</p>
                            <p>+91 95813 81907</p>
                        </div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon"><i class="fa fa-envelope"></i></div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p>www.vbmrasicrackers.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="contact-form">
                    <?php if($msg): ?>
                        <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-sm-6">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-sm-6">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <input type="text" name="phone" class="form-control" placeholder="Phone Number">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" name="subject" class="form-control" placeholder="Subject">
                            </div>
                        </div>
                        <textarea name="message" class="form-control" placeholder="Your Message" required></textarea>
                        
                        <button type="submit" class="btn-submit">Send Message <i class="fa fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

</body>
</html>
