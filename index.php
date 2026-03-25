<?php
require("includes/common.php");

if (isset($_SESSION["email"])) {
    header("location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home | VBM RASI Crackers Store</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <!-- Google Fonts -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Grandstander|Tangerine|Cinzel:400,700|Montserrat:400,700|Open+Sans:400,400i">

    <style>
        body{overflow-x:hidden;}

        /* ================= INTRO ================= */
        #intro{
            position:fixed;
            top:0; left:0;
            width:100%;
            height:100vh;
            background:black;
            display:flex;
            align-items:center;
            justify-content:center;
            z-index:9999;
        }
        .intro-content{text-align:center;color:gold;}
        .intro-logo{
            width:320px;
            filter:drop-shadow(0 0 35px orange);
        }
        .intro-content h1{
            font-family:Tangerine;
            font-size:70px;
        }

        #main-content{display:none;}

        /* ================= HERO ================= */
        .hero{
            height:90vh;
            background:
            linear-gradient(to right, rgba(0,0,0,.7), rgba(0,0,0,.3)),
            url(images/indback.png);
            background-size:cover;
            background-position:center;
            color:#fff;
            display:flex;
            align-items:center;
            padding-left:80px;
            position:relative;
        }
        .hero h1{
            font-family:Tangerine;
            font-size:65px;
        }

        /* ================= BRANDS ================= */
        .brands{
            padding:60px 0;
            background:#fff;
            text-align:center;
        }
        .brands h2{
            color:red;
            font-weight:bold;
            margin-bottom:40px;
        }
        .brand-slider{
            overflow:hidden;
            position:relative;
        }
        .brand-track{
            display:flex;
            width:calc(250px * 16);
            animation: scroll 25s linear infinite;
        }
        .brand{
            width:250px;
            padding:20px;
        }
        .brand img{
            max-width:100%;
            height:100px;
            object-fit:contain;
            filter:grayscale(20%);
            transition:0.3s;
        }
        .brand img:hover{
            filter:none;
            transform:scale(1.1);
        }
        @keyframes scroll{
            0%{transform:translateX(0);}
            100%{transform:translateX(-50%);}
        }

        /* ================= TESTIMONIALS ================= */
        .testimonials{
            padding: 100px 0;
            background: radial-gradient(circle at center, #1a1a1a 0%, #000000 100%);
            position: relative;
            overflow: hidden;
        }
        
        /* Background Elements */
        .testimonials::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.03) 10%, transparent 10%);
            background-size: 50px 50px;
            animation: moveBackground 100s linear infinite;
            z-index: 0;
            opacity: 0.5;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .testimonials .container {
            position: relative;
            z-index: 2;
        }

        .testimonials h2{
            color: transparent;
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            background-clip: text;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            margin-bottom: 80px;
            font-size: 48px;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
            text-align: center;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .testimonials h2::after {
            content: '';
            display: block;
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #ffd700, transparent);
            margin: 20px auto 0;
        }

        .testimonial-marquee-container {
            width: 100%;
            overflow: hidden;
            padding: 20px 0;
            position: relative;
        }

        .testimonial-marquee-track {
            display: flex;
            gap: 40px;
            width: max-content;
            animation: marquee-scroll 40s linear infinite;
        }

        .testimonial-marquee-track:hover {
            animation-play-state: paused;
        }

        @keyframes marquee-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .testimonial-card {
            flex: 0 0 400px; /* Fixed width for cards */
            background: rgba(20, 20, 20, 0.6);
            border: 1px solid rgba(255, 215, 0, 0.1);
            padding: 40px;
            border-radius: 20px;
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            overflow: hidden;
        }

        .testimonial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.1), transparent);
            transition: 0.5s;
        }

        .testimonial-card:hover::before {
            left: 100%;
        }

        .testimonial-card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: rgba(255, 215, 0, 0.5);
            box-shadow: 0 30px 60px rgba(0,0,0,0.8), 0 0 20px rgba(255, 152, 0, 0.2);
            background: rgba(30, 30, 30, 0.8);
        }
        
        .quote-icon {
            font-size: 60px;
            background: linear-gradient(to bottom, #ffd700, #ff8c00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: absolute;
            top: 20px;
            right: 30px;
            opacity: 0.2;
            font-family: serif;
        }

        .testimonial-text {
            color: #f0f0f0;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 30px;
            font-style: italic;
            font-family: 'Open Sans', sans-serif;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-text::before {
            content: '"';
            font-size: 30px;
            color: #ffd700;
            margin-right: 5px;
        }
        
        .testimonial-text::after {
            content: '"';
            font-size: 30px;
            color: #ffd700;
            margin-left: 5px;
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 25px;
        }

        .customer-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #000;
            font-size: 24px;
            border: 2px solid #fff;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
        }

        .customer-details h4 {
            margin: 0;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.5px;
        }
        
        .customer-details span {
            display: block;
            margin-top: 5px;
            color: #ffd700;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>

<!-- ================= INTRO ================= -->
<div id="intro">
    <div class="fireworks-container"></div>
    <div class="intro-content">
        <img src="images/vbm_logo.png" class="intro-logo">
        <h1 class="glow-text">Welcome to VBM RASI Crackers</h1>
        <p class="subtitle">Experience the Magic of Celebration</p>
        <div class="loading-bar">
            <div class="progress"></div>
        </div>
    </div>
</div>

<div id="main-content">

<?php include "includes/header.php"; ?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-content">
        <h1>VBM RASI Crackers Store</h1>
        <p>Vadakampatti Trusted Crackers Store</p>
        <p><strong>Upto 40% OFF</strong> on festival products</p>
        <div class="hero-btns">
            <a href="products.php" class="btn btn-danger btn-lg shine-btn">View Crackers</a>
            <a href="signup.php" class="btn btn-default btn-lg glass-btn">Shop Now</a>
        </div>
    </div>
</section>

<!-- ================= BRANDS ================= -->
<section class="brands">
    <h2>Brands We Handle</h2>

    <div class="brand-slider">
        <div class="brand-track">
            <!-- duplicate logos for smooth loop -->
            <?php
            $brands = [
                "celebrity.png","skyking.png","anil.png","bunny.png",
                "dynamite.png","kannan.png","skf.png","srivin.png","win.png"
            ];
            foreach(array_merge($brands,$brands) as $brand){
                echo '<div class="brand">
                        <img src="images/brands/'.$brand.'" alt="Brand">
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- ================= TESTIMONIALS (GRID) ================= -->
<section class="testimonials">
    <div class="container">
        <h2>What Our Customers Say</h2>
        
        <div class="testimonial-marquee-container">
            <div class="testimonial-marquee-track">
                <?php
                // Fetch messages from DB
                $q = "SELECT name, message FROM contact_queries ORDER BY id DESC LIMIT 10";
                $res = mysqli_query($con, $q);
                
                // Hardcoded defaults if DB empty
                $defaults = [
                    ["name"=>"Prathaban", "msg"=>"Best quality crackers! The packing was very safe and delivery was on time. Highly recommended for Diwali shopping!"],
                    ["name"=>"Praveen", "msg"=>"Fast delivery in Madurai. The support team was very helpful in choosing the right combo packs."],
                    ["name"=>"Ram Kumar", "msg"=>"Trusted shop, very safe packing. I have been buying from VBM Rasi for 3 years now. Never disappointed."],
                    ["name"=>"Suresh", "msg"=>"Excellent service and genuine standard fireworks. The discounts are real and very good compared to market price."]
                ];
                
                $messages = [];
                if ($res && mysqli_num_rows($res) > 0) {
                     while($row = mysqli_fetch_assoc($res)){
                         $messages[] = [
                             "name" => $row['name'], 
                             "msg" => $row['message']
                         ];
                     }
                } else {
                    $messages = $defaults;
                }
                
                // Duplicate records for infinite scroll
                $final_messages = array_merge($messages, $messages);
                
                foreach($final_messages as $m): 
                    $initial = strtoupper(substr($m['name'], 0, 1));
                ?>
                
                <div class="testimonial-card">
                    <div class="quote-icon">❝</div>
                    <p class="testimonial-text">
                        <?= htmlspecialchars($m['msg']) ?>
                    </p>
                    <div class="customer-info">
                        <div class="customer-avatar"><?= $initial ?></div>
                        <div class="customer-details">
                            <h4><?= htmlspecialchars($m['name']) ?></h4>
                            <span>Verified Customer</span>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>

</div>

<style>
/* INTRO STYLES */
#intro {
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100vh;
    background: #000;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.fireworks-container {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, #020202 10%, #000000 90%);
    z-index: 1;
}

.firework {
    position: absolute;
    width: 5px;
    height: 5px;
    border-radius: 50%;
    animation: explode 1s ease-out forwards;
}

@keyframes explode {
    0% { transform: scale(1); opacity: 1; box-shadow: 0 0 0 0 yellow; }
    100% { transform: scale(30); opacity: 0; box-shadow: 0 0 20px 20px rgba(255,215,0,0); }
}

.intro-content {
    z-index: 10;
    text-align: center;
    position: relative;
    animation: zoomIn 1s ease-out;
}

.intro-logo {
    width: 250px;
    margin-bottom: 20px;
    filter: drop-shadow(0 0 20px gold);
    animation: float 3s ease-in-out infinite;
}

.glow-text {
    font-family: 'Montserrat', sans-serif;
    font-size: 50px;
    color: #fff;
    text-shadow: 0 0 10px #ff4500, 0 0 20px #ff4500, 0 0 30px #ff4500;
    margin-bottom: 10px;
}

.subtitle {
    color: #ffd700;
    font-size: 24px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 30px;
}

.loading-bar {
    width: 300px;
    height: 4px;
    background: #333;
    margin: 0 auto;
    border-radius: 2px;
    overflow: hidden;
}

.progress {
    width: 0%;
    height: 100%;
    background: linear-gradient(90deg, #ff4500, #ffd700);
    animation: load 2.5s ease-in-out forwards;
}

@keyframes load {
    0% { width: 0%; }
    100% { width: 100%; }
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* HERO BUTTONS */
.shine-btn {
    position: relative;
    overflow: hidden;
    background: linear-gradient(45deg, #ff0000, #b30000);
    border: none;
}
.shine-btn:after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(to bottom right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.13) 77%, rgba(255,255,255,0.5) 92%, rgba(255,255,255,0) 100%);
    transform: rotate(45deg);
    animation: shine-sweep 3s infinite;
}
@keyframes shine-sweep {
    0% { left: -50%; top: -50%; }
    100% { left: 100%; top: 100%; }
}

.glass-btn {
    background: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.5);
    backdrop-filter: blur(5px);
}
.glass-btn:hover {
    background: white;
    color: black;
}

</style>

<script>
// Fireworks Logic
function createFirework() {
    const colors = ['#ff0000', '#ffd700', '#ff4500', '#00ff00', '#00ffff'];
    const container = document.querySelector('.fireworks-container');
    const firework = document.createElement('div');
    firework.classList.add('firework');
    
    const x = Math.random() * 100;
    const y = Math.random() * 100;
    
    firework.style.left = x + '%';
    firework.style.top = y + '%';
    firework.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
    firework.style.boxShadow = `0 0 10px ${firework.style.backgroundColor}`;
    
    container.appendChild(firework);
    
    setTimeout(() => {
        firework.remove();
    }, 1000);
}

// Start fireworks
let fireworkInterval = setInterval(createFirework, 200);

// Intro Transition
setTimeout(function(){
    clearInterval(fireworkInterval);
    const intro = document.getElementById("intro");
    intro.style.transition = "opacity 1s ease-out, transform 1s ease-out";
    intro.style.opacity = "0";
    intro.style.transform = "translateY(-100%)"; // Dramatic exit upwards
    
    setTimeout(() => {
        intro.style.display = "none";
        document.getElementById("main-content").style.display = "block";
        document.body.style.overflow = "auto";
        
        // Trigger animations/entrance for main content if needed
    }, 1000);
}, 3000); // 3 seconds intro
</script>

</body>
</html>
