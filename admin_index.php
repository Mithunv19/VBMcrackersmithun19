<?php
require("includes/common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel | VBM RASI Crackers</title>

<link rel="stylesheet"
href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
/* ===== GLOBAL ===== */
html,body{
    height:100%;
    margin:0;
    font-family:'Poppins',sans-serif;
    overflow:hidden;
}

/* ===== SKY BACKGROUND ===== */
body{
    background:
      radial-gradient(circle at bottom, #ff9f1a 0%, transparent 35%),
      radial-gradient(circle at top, #1e3799 0%, #020111 70%);
    animation: skyShift 10s infinite alternate;
}

@keyframes skyShift{
    0%{filter:hue-rotate(0deg);}
    100%{filter:hue-rotate(25deg);}
}

/* ===== STARS ===== */
.star{
    position:absolute;
    width:2px;
    height:2px;
    background:white;
    border-radius:50%;
    opacity:.6;
    animation: twinkle 3s infinite ease-in-out;
}
@keyframes twinkle{
    0%,100%{opacity:.2;}
    50%{opacity:1;}
}

/* ===== FIREWORK ===== */
.firework{
    position:absolute;
    width:4px;
    height:4px;
    background:transparent;
    top:50%;
    left:50%;
}

.firework span{
    position:absolute;
    width:4px;
    height:4px;
    background:gold;
    border-radius:50%;
    transform-origin:center;
    animation: blast 2.8s infinite ease-out;
}

@keyframes blast{
    0%{transform:scale(0); opacity:1;}
    100%{
        transform:translate(var(--x),var(--y)) scale(1.8);
        opacity:0;
    }
}

/* ===== ADMIN CARD ===== */
.admin-box{
    position:relative;
    margin-top:120px;
    padding:50px 40px;
    border-radius:25px;
    background:rgba(0,0,0,0.55);
    backdrop-filter:blur(12px);
    box-shadow:
      0 0 40px rgba(255,153,0,.5),
      inset 0 0 25px rgba(255,255,255,.1);
    color:#fff;
    animation: float 4s infinite ease-in-out;
}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-12px);}
}

.admin-box h2{
    font-family:'Orbitron',sans-serif;
    font-weight:700;
    letter-spacing:2px;
    color:#ffb703;
    text-shadow:0 0 20px rgba(255,183,3,.9);
}

.tagline{
    font-size:14px;
    color:#ddd;
    margin-bottom:30px;
}

/* ===== BUTTONS ===== */
.btn{
    border-radius:50px;
    padding:14px;
    font-size:16px;
    border:none;
    transition:.4s;
    position:relative;
    overflow:hidden;
}

.btn:before{
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.6),transparent);
    transition:.5s;
}

.btn:hover:before{left:100%;}

.btn-login{
    background:linear-gradient(45deg,#ff512f,#f09819);
    color:#fff;
    box-shadow:0 0 25px rgba(255,81,47,.7);
}

.btn-signup{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:#fff;
    box-shadow:0 0 25px rgba(0,114,255,.7);
}

.btn-back{
    background:#fff;
    color:#000;
}

.btn:hover{
    transform:scale(1.08);
}

/* ===== FOOTER ===== */
footer{
    position:absolute;
    bottom:15px;
    width:100%;
    text-align:center;
    color:#ccc;
    font-size:13px;
}
</style>
</head>

<body>

<!-- STARS -->
<?php for($i=0;$i<80;$i++): ?>
<div class="star" style="
top:<?=rand(0,100)?>%;
left:<?=rand(0,100)?>%;
animation-delay:<?=rand(0,5)?>s;"></div>
<?php endfor; ?>

<!-- FIREWORK -->
<div class="firework">
<?php
$colors=['gold','orange','red','deepskyblue','lime'];
for($i=0;$i<20;$i++):
$x=rand(-200,200).'px';
$y=rand(-200,200).'px';
$color=$colors[array_rand($colors)];
?>
<span style="--x:<?=$x?>;--y:<?=$y?>;background:<?=$color?>;"></span>
<?php endfor; ?>
</div>

<div class="container">
<div class="row">
<div class="col-sm-6 col-sm-offset-3">

<div class="admin-box text-center">
<h2>🔥 ADMIN CONTROL 🔥</h2>
<p class="tagline">VBM RASI Crackers • Premium Management Zone</p>

<a href="admin_login.php" class="btn btn-login btn-block btn-lg">
🔐 Admin Login
</a><br>

<a href="admin_signup.php" class="btn btn-signup btn-block btn-lg">
📝 Admin Signup
</a><br>

<a href="index.php" class="btn btn-back btn-block">
⬅ Back to Home
</a>
</div>

</div>
</div>
</div>

<footer>
© <?=date("Y")?> VBM RASI Crackers • Feel The Fire 🔥
</footer>

</body>
</html>
