
<?php
require("includes/common.php");

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    // Sanitize inputs
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $raw_password = $_POST['password'];
    $password = md5($raw_password); // You can upgrade to password_hash() later

    // Fetch admin
    $query = "SELECT id, name, email, password FROM admins WHERE email='$email'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($row['password'] === $password) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Incorrect Password";
        }
    } else {
        $error = "❌ Admin Email Not Found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | VBM RASI Crackers</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
html, body {
    height:100%;
    margin:0;
    font-family:'Poppins',sans-serif;
    overflow:hidden;
}

/* Background Sky */
body {
    background: 
      radial-gradient(circle at bottom,#ffb703 0%,transparent 35%),
      radial-gradient(circle at top,#1e3799 0%,#020111 70%);
    display:flex;
    align-items:center;
    justify-content:center;
    animation: hue 12s infinite alternate;
}
@keyframes hue { 0% { filter:hue-rotate(0deg);} 100% { filter:hue-rotate(25deg);} }

/* Stars */
.star {
    position:absolute;
    width:2px;
    height:2px;
    background:white;
    border-radius:50%;
    opacity:.7;
    animation: twinkle 3s infinite ease-in-out;
}
@keyframes twinkle {0%,100%{opacity:.2;} 50%{opacity:1;}}

/* Login Box */
.login-box {
    width:100%;
    max-width:420px;
    padding:45px 40px;
    border-radius:25px;
    background:rgba(0,0,0,.55);
    backdrop-filter:blur(14px);
    box-shadow:0 0 40px rgba(255,183,3,.5), inset 0 0 25px rgba(255,255,255,.1);
    color:#fff;
    animation: float 4s infinite ease-in-out;
    position:relative;
}
@keyframes float {0%,100%{transform:translateY(0);} 50%{transform:translateY(-12px);}}

.login-box h2 {
    font-family:'Orbitron',sans-serif;
    color:#ffb703;
    text-align:center;
    text-shadow:0 0 18px rgba(255,183,3,.9);
}
.sub { text-align:center; font-size:13px; color:#ccc; margin-bottom:25px; }

/* Inputs */
.form-control { border-radius:50px; height:45px; border:none; padding-left:18px; }

/* Password Toggle */
.password-box { position:relative; }
.show-btn { position:absolute; right:18px; top:12px; font-size:13px; cursor:pointer; color:#337ab7; }

/* Buttons */
.btn-login {
    border-radius:50px;
    padding:12px;
    font-size:16px;
    background:linear-gradient(45deg,#ff512f,#f09819);
    border:none;
    color:#fff;
    box-shadow:0 0 25px rgba(255,81,47,.7);
    transition:.4s;
}
.btn-login:hover { transform:scale(1.08); }
.back-btn { background:#fff; color:#000; border-radius:50px; }

/* Error Box */
.error-box {
    background:rgba(255,0,0,.15);
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
    color:#ffb3b3;
}

/* Footer */
.footer { position:absolute; bottom:18px; width:100%; text-align:center; font-size:13px; color:#ccc; }
</style>
</head>
<body>

<!-- Stars -->
<?php for($i=0;$i<70;$i++): ?>
<div class="star" style="top:<?=rand(0,100)?>%; left:<?=rand(0,100)?>%; animation-delay:<?=rand(0,5)?>s;"></div>
<?php endfor; ?>

<div class="login-box">
<h2>🔐 ADMIN LOGIN</h2>
<p class="sub">VBM RASI Crackers • Secure Control Panel</p>

<?php if($error): ?>
<div class="error-box"><?= $error ?></div>
<?php endif; ?>

<form method="post" autocomplete="off">

    <!-- Fake hidden inputs to prevent autofill -->
    <input type="text" style="display:none">
    <input type="password" style="display:none">

    <input type="email"
           name="email"
           class="form-control"
           placeholder="Admin Email"
           autocomplete="new-email"
           required><br>

    <div class="password-box">
        <input type="password"
               name="password"
               id="adminPassword"
               class="form-control"
               placeholder="Password"
               autocomplete="new-password"
               required>
        <span class="show-btn" onclick="togglePassword()">Show</span>
    </div><br>

    <button name="login" class="btn btn-login btn-block">LOGIN</button>
</form>

<br>
<a href="admin_index.php" class="btn back-btn btn-block">⬅ Back to Admin Panel</a>
</div>

<div class="footer">© <?=date("Y")?> VBM RASI Crackers • Admin Zone 🔥</div>

<script>
function togglePassword(){
    const pass = document.getElementById("adminPassword");
    const btn = document.querySelector(".show-btn");
    if(pass.type === "password"){
        pass.type = "text"; btn.innerHTML = "Hide";
    } else {
        pass.type = "password"; btn.innerHTML = "Show";
    }
}

// Extra: clear any browser autofill on load
window.onload = function(){
    document.querySelector('input[name="email"]').value = "";
    document.querySelector('input[name="password"]').value = "";
};
</script>

</body>
</html>
