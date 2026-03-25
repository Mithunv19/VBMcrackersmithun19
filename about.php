<?php include 'includes/common.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Our Legacy | VBM RASI Crackers</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;400;600;800&family=Playfair+Display:italic,wght@0,700;1,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gold: #FFD700;
            --accent-gold: #FFF5B7;
            --deep-black: #050505;
            --glass-bg: rgba(0, 0, 0, 0.8);
            --glass-border: rgba(255, 215, 0, 0.4);
            --luxury-shadow: 0 25px 60px rgba(0,0,0,0.8);
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--deep-black);
            background-image: radial-gradient(circle at center, #111 0%, #000 100%);
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
            line-height: 1.8;
        }

        /* ================= PREMIUM TITLES ================= */
        h1, h2, h3 {
            font-family: 'Cinzel', serif;
            letter-spacing: 3px;
            color: var(--primary-gold);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        /* ================= REVEAL ANIMATIONS ================= */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1.2s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* ================= HERO SECTION ================= */
        .about-hero {
            height: 75vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('images/about_bg_diwali.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            border-bottom: 3px solid var(--primary-gold);
        }

        .hero-text h1 {
            font-size: 80px;
            margin-bottom: 25px;
            color: #fff;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 8px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.8), 2px 2px 10px #000;
            animation: fadeInDown 1.5s ease-out;
        }

        .hero-text p {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 28px;
            color: var(--primary-gold);
            letter-spacing: 3px;
            text-shadow: 1px 1px 5px #000;
            animation: fadeInUp 1.5s ease-out;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ================= STORY SECTION ================= */
        .story-section {
            padding: 120px 0;
            position: relative;
        }

        .glass-story {
            background: rgba(0, 0, 0, 0.85); /* Darker for better contrast */
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            padding: 80px;
            border-radius: 40px;
            border: 1px solid var(--primary-gold); /* Gold border */
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.1);
            margin-bottom: 100px;
        }

        .story-section h2 {
            font-size: 45px;
            margin-bottom: 40px;
            color: var(--primary-gold);
            text-transform: uppercase;
        }

        .story-text {
            font-size: 20px; /* Slightly larger */
            color: #fff; /* Pure white for maximum visibility */
            font-weight: 400;
            text-shadow: 1px 1px 2px #000;
        }

        /* ================= VALUES CARDS ================= */
        .value-card {
            background: rgba(20, 20, 20, 0.9);
            border: 1px solid var(--glass-border);
            padding: 50px;
            border-radius: 30px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .value-card:hover {
            transform: translateY(-15px);
            background: #111;
            border-color: var(--primary-gold);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.3);
        }

        .value-card h4 {
            color: var(--primary-gold);
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        /* ICON ANIMATIONS */
        .fa-medal { animation: pulse 3s infinite; }
        .fa-shield-halved { animation: heartbeat 4s infinite; }
        .fa-handshake { animation: float 3s ease-in-out infinite; }
        .fa-truck-fast { animation: shift 3s infinite; }

        @keyframes pulse {
            0%, 100% { filter: drop-shadow(0 0 5px var(--primary-gold)); }
            50% { filter: drop-shadow(0 0 20px var(--primary-gold)); }
        }
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        /* ================= SHOP PHOTO INTEGRATION ================= */
        .shop-photo-container {
            position: relative;
            width: 100%;
            height: 400px; /* Matched to story section height */
            border-radius: 30px;
            overflow: hidden;
            border: 2px solid var(--primary-gold);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .shop-photo-container:hover {
            transform: scale(1.02) rotate(1deg);
            box-shadow: 0 0 60px rgba(255, 215, 0, 0.4);
        }

        .shop-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.8s;
        }

        .shop-photo-container:hover .shop-photo {
            transform: scale(1.1);
            filter: brightness(1.1);
        }

        .photo-badge {
            position: absolute;
            bottom: 25px;
            right: 25px;
            background: var(--primary-gold);
            color: #000;
            padding: 10px 25px;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 14px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            z-index: 5;
        }

        /* ================= STATS SECTION ================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            text-align: center;
            margin-top: 80px;
            padding: 60px 0;
            border-top: 2px solid var(--primary-gold);
        }

        .stat-item h4 {
            font-size: 60px; /* Larger and bolder */
            font-weight: 900;
            color: var(--primary-gold);
            margin: 0;
            text-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
        }

        .stat-item p {
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 14px;
            color: #fff;
            font-weight: 700;
        }

        /* ================= GALLERY SECTION ================= */
        .gallery-section {
            padding: 100px 0;
            background: rgba(0,0,0,0.2);
        }

        .shop-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .gallery-item {
            position: relative;
            height: 350px;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            cursor: pointer;
        }

        .gallery-item img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: all 0.8s cubic-bezier(0.2, 1, 0.3, 1);
        }

        .gallery-item:hover img {
            transform: scale(1.15) rotate(2deg);
            filter: brightness(0.7);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
            display: flex;
            align-items: flex-end;
            padding: 40px;
            opacity: 0;
            transition: 0.5s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h4 {
            color: var(--accent-gold);
            font-family: 'Cinzel', serif;
            font-size: 20px;
        }

        /* ================= BRANDS OVERHAUL ================= */
        .brands-section {
            padding: 100px 0;
            background: #000;
        }

        .brand-track {
            display: flex;
            gap: 80px;
            animation: marquee 40s linear infinite;
        }

        .brand-item img {
            height: 60px;
            filter: grayscale(1) brightness(2);
            opacity: 0.4;
            transition: 0.5s;
        }

        .brand-item:hover img {
            filter: grayscale(0) brightness(1);
            opacity: 1;
            transform: scale(1.2);
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ================= MOBILE OPTIMIZATION ================= */
        @media(max-width: 768px) {
            .hero-text h1 { font-size: 40px; }
            .glass-story { padding: 40px; }
            .stats-grid { grid-template-columns: 1fr; gap: 40px; }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<!-- ================= PREMIUM HERO ================= -->
<section class="about-hero">
    <div class="hero-text">
        <h1>Legacy of Brilliance</h1>
        <p>Illuminating celebrations for over two decades.</p>
    </div>
</section>

<!-- ================= STORY SECTION ================= -->
<div class="container story-section">
    <div class="glass-story reveal">
        <div class="row">
            <div class="col-md-6">
                <h2>Our Vision</h2>
                <p class="story-text">
                    Founded in the heart of Vadakampatti, VBM RASI Crackers has evolved from a small local distributor to a premier destination for high-end fireworks. We don't just sell crackers; we deliver the soundtrack to your happiest memories.
                </p>
                <p class="story-text">
                    Our commitment to ethical sourcing and rigorous safety standards ensures that every spark reflects our dedication to excellence.
                </p>
            </div>
            <div class="col-md-6">
                <div class="shop-photo-container">
                    <img src="images/shop/actual_shop.png" alt="VBM RASI Store Front" class="shop-photo">
                    <div class="photo-badge">Our Store</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-item">
                <h4>25+</h4>
                <p>Years of Legacy</p>
            </div>
            <div class="stat-item">
                <h4>500+</h4>
                <p>Premium Products</p>
            </div>
            <div class="stat-item">
                <h4>10k+</h4>
                <p>Loyal Families</p>
            </div>
        </div>
    </div>

    <!-- VALUE PILLARS -->
    <div class="row">
        <div class="col-md-4 reveal">
            <div class="value-card">
                <i class="fas fa-shield-halved"></i>
                <h4>Safety First</h4>
                <p style="color: #aaa;">Tested and verified under industrial safety protocols.</p>
            </div>
        </div>
        <div class="col-md-4 reveal" style="transition-delay: 0.2s;">
            <div class="value-card">
                <i class="fas fa-handshake"></i>
                <h4>Direct Trust</h4>
                <p style="color: #aaa;">Generations of families rely on our fair pricing and honesty.</p>
            </div>
        </div>
        <div class="col-md-4 reveal" style="transition-delay: 0.4s;">
            <div class="value-card">
                <i class="fas fa-truck-fast"></i>
                <h4>Swift Magic</h4>
                <p style="color: #aaa;">Express delivery ensuring your celebrations are never delayed.</p>
            </div>
        </div>
    </div>
</div>

<!-- ================= SHOP GALLERY ================= -->
<section class="gallery-section reveal">
    <div class="container text-center">
        <h2 style="margin-bottom: 60px;">The VBM Experience</h2>
        <div class="shop-gallery">
            <?php for($i=1; $i<=6; $i++): ?>
            <div class="gallery-item">
                <img src="images/shop/shopimg<?= $i ?>.png" alt="Shop Image">
                <div class="gallery-overlay">
                    <h4>Luxury Showroom View <?= $i ?></h4>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ================= BRANDS MARQUEE ================= -->
<section class="brands-section">
    <div class="container reveal">
        <h2 class="text-center" style="margin-bottom: 80px; font-size: 30px;">Distinguished Partnerships</h2>
        <div style="overflow: hidden;">
            <div class="brand-track">
                <?php
                $brands = ["celebrity.png","skyking.png","anil.png","bunny.png","dynamite.png","kannan.png","skf.png","srivin.png","win.png"];
                foreach(array_merge($brands,$brands) as $b):
                ?>
                <div class="brand-item">
                    <img src="images/brands/<?= $b ?>" alt="Brand">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- REVEAL SCRIPT -->
<script>
    const observerOptions = { threshold: 0.1 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

</body>
</html>
