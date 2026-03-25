<?php
require("includes/common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Safety Protocol | VBM RASI Crackers</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Fonts: Playfair Display (Classy) and Lato (Clean) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Lato', sans-serif;
            color: #333;
            padding-top: 70px; /* Space for navbar, if header is fixed */
        }

        /* Cinematic/Classy Header Section */
        .page-header-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/indback.png');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            text-align: center;
            color: #fff;
            margin-bottom: 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            border-bottom: 5px solid #d4af37; /* Gold */
            position: relative;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 4.5em;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 15px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
        }

        .page-subtitle {
            font-size: 1.6em;
            font-weight: 300;
            color: #eeeeee;
            letter-spacing: 1px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        }

        /* Classy Cards */
        .safety-card {
            background: #fff;
            border: none;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .safety-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        /* Card Image Cap */
        .safety-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 4px solid #eee;
        }

        /* Specific Borders/Colors */
        .safety-card.safe .safety-card-img { border-bottom-color: #2ecc71; }
        .safety-card.warning .safety-card-img { border-bottom-color: #e74c3c; }
        .safety-card.time .safety-card-img { border-bottom-color: #f39c12; }
        .safety-card.rules .safety-card-img { border-bottom-color: #3498db; }

        .card-content {
            padding: 30px;
        }

        .safety-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            margin-top: 0;
            margin-bottom: 25px;
            color: #2c3e50;
            display: flex;
            align-items: center;
        }
        
        .safety-card h3 i {
            margin-right: 15px;
            font-size: 32px;
        }

        .safety-card.safe h3 i { color: #2ecc71; }
        .safety-card.warning h3 i { color: #e74c3c; }
        .safety-card.time h3 i { color: #f39c12; }
        .safety-card.rules h3 i { color: #3498db; }

        /* List Styling */
        .safety-list {
            padding-left: 0;
            list-style: none;
        }

        .safety-list li {
            position: relative;
            padding-left: 35px;
            margin-bottom: 18px;
            font-size: 16px;
            line-height: 1.6;
            color: #555;
            display: flex;
            align-items: flex-start;
        }

        .safety-list li i {
            position: absolute;
            left: 0;
            top: 4px;
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        .safe .safety-list li i { color: #2ecc71; }
        .warning .safety-list li i { color: #e74c3c; }
        .time .safety-list li i { color: #f39c12; }
        .rules .safety-list li i { color: #3498db; }

        /* Footer/Disclaimer Area */
        .disclaimer-section {
            background-color: #fff;
            border-left: 6px solid #800000;
            padding: 30px;
            margin: 40px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-radius: 4px;
        }

        .btn-classy {
            background-color: #800000;
            color: #d4af37;
            border: 2px solid #800000;
            padding: 14px 40px;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            transition: all 0.3s;
            border-radius: 4px;
        }

        .btn-classy:hover {
            background-color: #fff;
            color: #800000;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(128,0,0,0.2);
        }

    </style>
</head>

<body>

<?php include "includes/header.php"; ?>

<!-- Hero Section -->
<div class="container-fluid page-header-section">
    <div class="row">
        <div class="col-md-12">
            <h1 class="page-title">Safety Guide</h1>
            <p class="page-subtitle">Excellence in Safety & Celebration</p>
        </div>
    </div>
</div>

<div class="container">

    <div class="row display-flex">
        
        <!-- Dos -->
        <div class="col-md-6 col-sm-12">
            <div class="safety-card safe">
                <img src="images/safety/safety1.png" alt="Safe Crackers" class="safety-card-img">
                <div class="card-content">
                    <h3><i class="fa fa-shield"></i> Recommended Practices</h3>
                    <ul class="safety-list">
                        <li><i class="fa fa-tree"></i> <strong>Open Space:</strong> Always operate in clear, open areas away from structures.</li>
                        <li><i class="fa fa-fire"></i> <strong>Safe Ignition:</strong> Use incense sticks (Agarbatti) for controlled lighting.</li>
                        <li><i class="fa fa-check-circle"></i> <strong>Apparel:</strong> Wear 100% Cotton garments for maximum safety.</li>
                        <li><i class="fa fa-tint"></i> <strong>Preparation:</strong> Keep a bucket of water or sand immediately accessible.</li>
                        <li><i class="fa fa-users"></i> <strong>Supervision:</strong> Minors must be supervised by adults at all times.</li>
                        <li><i class="fa fa-arrows-h"></i> <strong>Distance:</strong> Retreat to a safe distance immediately after ignition.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Don'ts -->
        <div class="col-md-6 col-sm-12">
            <div class="safety-card warning">
                <img src="images/safety/safety2.jpg" alt="Hazards" class="safety-card-img">
                <div class="card-content">
                    <h3><i class="fa fa-exclamation-triangle"></i> Strict Prohibitions</h3>
                    <ul class="safety-list">
                        <li><i class="fa fa-home"></i> <strong>Indoors:</strong> Never ignite crackers within confined spaces.</li>
                        <li><i class="fa fa-hand-stop-o"></i> <strong>Hand-held:</strong> Do not hold crackers in hand during ignition.</li>
                        <li><i class="fa fa-ban"></i> <strong>Targeting:</strong> Never aim or throw crackers at individuals or animals.</li>
                        <li><i class="fa fa-fire-extinguisher"></i> <strong>Fabrics:</strong> Avoid synthetic materials like Nylon or Polyester.</li>
                        <li><i class="fa fa-bomb"></i> <strong>Re-ignition:</strong> Never attempt to relight a dud or failed cracker.</li>
                        <li><i class="fa fa-beer"></i> <strong>Intoxication:</strong> Zero tolerance for alcohol while handling pyrotechnics.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <div class="row display-flex">
        
        <!-- Timing -->
        <div class="col-md-6 col-sm-12">
            <div class="safety-card time">
                <img src="images/safety/safety3.png" alt="Timing" class="safety-card-img">
                <div class="card-content">
                    <h3><i class="fa fa-clock-o"></i> Timing & Etiquette</h3>
                    <ul class="safety-list">
                        <li><i class="fa fa-calendar-check-o"></i> Adhere strictly to government-permitted operating hours.</li>
                        <li><i class="fa fa-moon-o"></i> Respect the peace of late-night hours.</li>
                        <li><i class="fa fa-hospital-o"></i> Exercise increased caution near hospitals and senior residences.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Legal -->
        <div class="col-md-6 col-sm-12">
            <div class="safety-card rules">
                <img src="images/safety/safety4.png" alt="Rules" class="safety-card-img">
                <div class="card-content">
                    <h3><i class="fa fa-gavel"></i> Legal Regulations</h3>
                    <ul class="safety-list">
                        <li><i class="fa fa-file-text-o"></i> Compliance with all local fire safety directives is mandatory.</li>
                        <li><i class="fa fa-certificate"></i> Purchase only certified and branded quality products.</li>
                        <li><i class="fa fa-volume-up"></i> Avoid usage of banned high-decibel crackers.</li>
                        <li><i class="fa fa-archive"></i> Store products in a cool, dry environment away from heat sources.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <!-- Disclaimer -->
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="disclaimer-section text-center">
                <i class="fa fa-info-circle fa-3x" style="color: #800000; margin-bottom: 20px;"></i>
                <p class="lead" style="margin: 0; font-size: 18px;">
                    <strong>Disclaimer:</strong> VBM RASI Crackers Store prioritizes customer safety above all. 
                    However, we are not liable for any incidents resulting from the misuse or negligent handling of our products. 
                    Please celebrate responsibly.
                </p>
            </div>
        </div>
    </div>

    <!-- Home Button -->
    <div class="row">
        <div class="col-md-12 text-center" style="margin-bottom: 60px;">
            <a href="index.php" class="btn btn-classy">
                <i class="fa fa-home"></i> Return to Home
            </a>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>

</body>
</html>
